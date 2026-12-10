<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $linkedApplication = null;

        if (auth()->check() && $request->filled('adoption_application_id')) {
            $linkedApplication = AdoptionApplication::with('animal')
                ->where('user_id', auth()->id())
                ->where('id', $request->input('adoption_application_id'))
                ->first();
        }

        $verifiedTotal = (int) Donation::where('payment_status', 'verified')->sum('amount');
        $verifiedCount = Donation::where('payment_status', 'verified')->count();

        return view('public.donations.index', compact(
            'linkedApplication',
            'verifiedTotal',
            'verifiedCount'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'donor_name' => $user ? 'nullable|string|max:255' : 'required|string|max:255',
            'donor_email' => 'nullable|email|max:255',
            'amount' => 'required|integer|min:10000|max:1000000000',
            'payment_method' => 'required|in:bank_transfer,qris,e_wallet',
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'notes' => 'nullable|string|max:1000',
            'adoption_application_id' => [
                'nullable',
                'integer',
                Rule::exists('adoption_applications', 'id')->where(function ($query) use ($user): void {
                    $query->where('user_id', $user ? $user->id : 0);
                }),
            ],
        ], [
            'donor_name.required' => 'Nama donatur wajib diisi.',
            'donor_email.email' => 'Format alamat email tidak valid.',
            'amount.required' => 'Nominal donasi wajib diisi.',
            'amount.integer' => 'Nominal donasi harus berupa angka.',
            'amount.min' => 'Nominal donasi minimal Rp 10.000.',
            'payment_method.required' => 'Pilih metode transfer.',
            'proof_of_payment.required' => 'Foto bukti transfer wajib diunggah.',
            'proof_of_payment.image' => 'Bukti transfer harus berupa gambar.',
            'proof_of_payment.max' => 'Ukuran file maksimal 2MB.',
        ]);

        $pathBukti = $request->file('proof_of_payment')->store('donations', 'public');

        Donation::create([
            'user_id' => $user ? $user->id : null,
            'adoption_application_id' => $user ? $request->input('adoption_application_id') : null,
            'donor_name' => $user ? $user->name : $request->donor_name,
            'donor_email' => $user ? $user->email : $request->donor_email,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'proof_of_payment' => $pathBukti,
            'payment_status' => 'pending',
            'donated_at' => now(),
            'notes' => $request->notes,
        ]);

        if ($user && $user->role === 'adopter') {
            return redirect()->route('adopter.donations.index')
                ->with('success', 'Terima kasih atas dukungan sukarela Anda. Bukti transfer sedang menunggu verifikasi pengurus.');
        }

        return redirect()->route('public.donations.index')
            ->with('success', 'Terima kasih atas dukungan sukarela Anda! Bukti transfer telah diterima dan akan segera diverifikasi pengurus.');
    }

    public function myDonations(): View
    {
        $donations = Donation::with('adoptionApplication.animal')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        $verifiedTotal = (int) Donation::where('user_id', auth()->id())
            ->where('payment_status', 'verified')
            ->sum('amount');

        $pendingCount = Donation::where('user_id', auth()->id())
            ->where('payment_status', 'pending')
            ->count();

        return view('adopter.donations.index', compact(
            'donations',
            'verifiedTotal',
            'pendingCount'
        ));
    }
}
