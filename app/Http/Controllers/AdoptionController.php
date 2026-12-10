<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdoptionController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('status', '');
        if (! in_array($statusFilter, ['pending', 'approved', 'completed', 'rejected'], true)) {
            $statusFilter = '';
        }

        $query = AdoptionApplication::with('animal.category')
            ->where('user_id', auth()->id());

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $applications = $query->latest()->paginate(10)->withQueryString();

        return view('adopter.adoptions.index', compact('applications', 'statusFilter'));
    }

    public function create(Request $request): View
    {
        $animals = Animal::with('category')
            ->where('status', 'available')
            ->orderBy('name')
            ->get();

        $selectedAnimalId = $request->input('animal_id');

        return view('adopter.adoptions.create', compact('animals', 'selectedAnimalId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'animal_id' => [
                'required',
                Rule::exists('animals', 'id')->where('status', 'available'),
            ],
            'phone' => 'required|string|max:25',
            'address' => 'required|string|max:1000',
            'reason_for_adoption' => 'required|string|min:10|max:2000',
        ], [
            'animal_id.required' => 'Pilih hewan yang ingin Anda adopsi.',
            'animal_id.exists' => 'Hewan yang dipilih tidak tersedia untuk diadopsi.',
            'phone.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'reason_for_adoption.required' => 'Alasan adopsi wajib diisi.',
            'reason_for_adoption.min' => 'Alasan adopsi minimal 10 karakter.',
        ]);

        // Cegah duplikasi pengajuan aktif (pending / approved) untuk hewan yang sama
        $sudahAda = AdoptionApplication::where('user_id', auth()->id())
            ->where('animal_id', $request->animal_id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($sudahAda) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['animal_id' => 'Anda sudah memiliki pengajuan aktif untuk hewan ini.']);
        }

        $application = AdoptionApplication::create([
            'user_id' => auth()->id(),
            'animal_id' => $request->animal_id,
            'phone' => $request->phone,
            'address' => $request->address,
            'reason_for_adoption' => $request->reason_for_adoption,
            'status' => 'pending',
        ]);

        return redirect()->route('adopter.adoptions.thanks', $application)
            ->with('success', 'Pengajuan adopsi berhasil dikirim. Pengurus akan meninjau formulir Anda.');
    }

    public function thanks(AdoptionApplication $adoption): View
    {
        if ($adoption->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $adoption->load('animal.category');

        return view('adopter.adoptions.thanks', compact('adoption'));
    }

    public function show(AdoptionApplication $adoption): View
    {
        if ($adoption->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        $adoption->load('animal.category');

        return view('adopter.adoptions.show', compact('adoption'));
    }

    public function edit(AdoptionApplication $adoption): View
    {
        if ($adoption->user_id !== auth()->id() || $adoption->status !== 'pending') {
            abort(403, 'Pengajuan tidak dapat diubah.');
        }

        $animals = Animal::with('category')
            ->where(function ($query) use ($adoption): void {
                $query->where('status', 'available')
                    ->orWhere('id', $adoption->animal_id);
            })
            ->orderBy('name')
            ->get();

        return view('adopter.adoptions.edit', compact('adoption', 'animals'));
    }

    public function update(Request $request, AdoptionApplication $adoption): RedirectResponse
    {
        if ($adoption->user_id !== auth()->id() || $adoption->status !== 'pending') {
            abort(403, 'Pengajuan tidak dapat diubah.');
        }

        $request->validate([
            'animal_id' => [
                'required',
                Rule::exists('animals', 'id')->where(function ($query) use ($adoption): void {
                    $query->where('status', 'available')
                        ->orWhere('id', $adoption->animal_id);
                }),
            ],
            'phone' => 'required|string|max:25',
            'address' => 'required|string|max:1000',
            'reason_for_adoption' => 'required|string|min:10|max:2000',
        ], [
            'animal_id.required' => 'Pilih hewan yang ingin Anda adopsi.',
            'animal_id.exists' => 'Hewan yang dipilih tidak tersedia.',
            'phone.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'reason_for_adoption.required' => 'Alasan adopsi wajib diisi.',
            'reason_for_adoption.min' => 'Alasan adopsi minimal 10 karakter.',
        ]);

        $duplikat = AdoptionApplication::where('user_id', auth()->id())
            ->where('animal_id', $request->animal_id)
            ->where('status', 'pending')
            ->where('id', '!=', $adoption->id)
            ->exists();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['animal_id' => 'Anda sudah memiliki pengajuan aktif lain untuk hewan ini.']);
        }

        $adoption->update([
            'animal_id' => $request->animal_id,
            'phone' => $request->phone,
            'address' => $request->address,
            'reason_for_adoption' => $request->reason_for_adoption,
        ]);

        return redirect()->route('adopter.adoptions.show', $adoption)
            ->with('success', 'Data pengajuan adopsi berhasil diperbarui.');
    }

    public function destroy(AdoptionApplication $adoption): RedirectResponse
    {
        if ($adoption->user_id !== auth()->id() || $adoption->status !== 'pending') {
            abort(403, 'Pengajuan tidak dapat dibatalkan.');
        }

        $adoption->delete();

        return redirect()->route('adopter.adoptions.index')
            ->with('success', 'Pengajuan adopsi berhasil dibatalkan.');
    }
}
