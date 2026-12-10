<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminAdoptionController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('status', '');
        if (! in_array($statusFilter, ['pending', 'approved', 'completed', 'rejected'], true)) {
            $statusFilter = '';
        }

        $counts = [
            'all' => AdoptionApplication::count(),
            'pending' => AdoptionApplication::where('status', 'pending')->count(),
            'approved' => AdoptionApplication::where('status', 'approved')->count(),
            'completed' => AdoptionApplication::where('status', 'completed')->count(),
            'rejected' => AdoptionApplication::where('status', 'rejected')->count(),
        ];

        $query = AdoptionApplication::with(['user', 'animal.category']);

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $applications = $query->latest()->paginate(12)->withQueryString();

        return view('admin.adoptions.index', compact('applications', 'statusFilter', 'counts'));
    }

    public function show(AdoptionApplication $adoption): View
    {
        $adoption->load(['user', 'animal.category']);

        $otherPendingCount = AdoptionApplication::where('animal_id', $adoption->animal_id)
            ->where('id', '!=', $adoption->id)
            ->where('status', 'pending')
            ->count();

        return view('admin.adoptions.show', compact('adoption', 'otherPendingCount'));
    }

    public function approve(Request $request, AdoptionApplication $adoption): RedirectResponse
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $result = DB::transaction(function () use ($adoption, $request): array {
            $lockedAdoption = AdoptionApplication::where('id', $adoption->id)->lockForUpdate()->firstOrFail();
            $lockedAnimal = Animal::where('id', $lockedAdoption->animal_id)->lockForUpdate()->firstOrFail();

            if ($lockedAdoption->status !== 'pending') {
                return ['ok' => false, 'message' => 'Hanya pengajuan berstatus menunggu yang dapat disetujui.'];
            }

            if ($lockedAnimal->status !== 'available') {
                return ['ok' => false, 'message' => 'Hewan ini sudah tidak tersedia (dipesan atau teradopsi).'];
            }

            $tanggal = now()->toDateString();

            $lockedAdoption->update([
                'status' => 'approved',
                'reviewed_at' => $tanggal,
                'admin_notes' => $request->admin_notes ?: 'Pengajuan disetujui. Silakan hubungi pengurus untuk jadwal pengambilan hewan.',
            ]);

            $lockedAnimal->update([
                'status' => 'reserved',
            ]);

            $autoRejected = AdoptionApplication::where('animal_id', $lockedAnimal->id)
                ->where('id', '!=', $lockedAdoption->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'reviewed_at' => $tanggal,
                    'admin_notes' => 'Mohon maaf, hewan ini telah dialokasikan kepada calon adopter lain.',
                ]);

            return ['ok' => true, 'auto_rejected' => $autoRejected];
        });

        if (! $result['ok']) {
            return redirect()->route('admin.adoptions.show', $adoption)
                ->with('error', $result['message']);
        }

        $infoTambahan = $result['auto_rejected'] > 0
            ? ' '.$result['auto_rejected'].' pengajuan menunggu lainnya untuk hewan ini otomatis ditolak.'
            : '';

        return redirect()->route('admin.adoptions.show', $adoption)
            ->with('success', 'Pengajuan disetujui dan status hewan diubah menjadi Reserved.'.$infoTambahan);
    }

    public function reject(Request $request, AdoptionApplication $adoption): RedirectResponse
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $result = DB::transaction(function () use ($adoption, $request): bool {
            $lockedAdoption = AdoptionApplication::where('id', $adoption->id)->lockForUpdate()->firstOrFail();

            if ($lockedAdoption->status !== 'pending') {
                return false;
            }

            $lockedAdoption->update([
                'status' => 'rejected',
                'reviewed_at' => now()->toDateString(),
                'admin_notes' => $request->admin_notes ?: 'Mohon maaf, pengajuan belum dapat kami setujui saat ini.',
            ]);

            return true;
        });

        if (! $result) {
            return redirect()->route('admin.adoptions.show', $adoption)
                ->with('error', 'Hanya pengajuan berstatus menunggu yang dapat ditolak.');
        }

        return redirect()->route('admin.adoptions.show', $adoption)
            ->with('success', 'Pengajuan adopsi telah ditolak. Status hewan tetap tersedia.');
    }

    public function complete(AdoptionApplication $adoption): RedirectResponse
    {
        $result = DB::transaction(function () use ($adoption): bool {
            $lockedAdoption = AdoptionApplication::where('id', $adoption->id)->lockForUpdate()->firstOrFail();
            $lockedAnimal = Animal::where('id', $lockedAdoption->animal_id)->lockForUpdate()->firstOrFail();

            if ($lockedAdoption->status !== 'approved' || $lockedAnimal->status !== 'reserved') {
                return false;
            }

            $lockedAdoption->update(['status' => 'completed']);
            $lockedAnimal->update(['status' => 'adopted']);

            return true;
        });

        if (! $result) {
            return redirect()->route('admin.adoptions.show', $adoption)
                ->with('error', 'Serah terima hanya dapat diselesaikan untuk pengajuan disetujui dengan hewan berstatus reserved.');
        }

        return redirect()->route('admin.adoptions.show', $adoption)
            ->with('success', 'Serah terima selesai! Hewan kini berstatus Adopted.');
    }
}
