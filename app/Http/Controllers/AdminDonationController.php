<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDonationController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->input('status', '');
        if (! in_array($statusFilter, ['pending', 'verified', 'rejected'], true)) {
            $statusFilter = '';
        }

        $counts = [
            'all' => Donation::count(),
            'pending' => Donation::where('payment_status', 'pending')->count(),
            'verified' => Donation::where('payment_status', 'verified')->count(),
            'rejected' => Donation::where('payment_status', 'rejected')->count(),
        ];

        $verifiedTotal = (int) Donation::where('payment_status', 'verified')->sum('amount');

        $query = Donation::with(['user', 'adoptionApplication.animal']);

        if ($statusFilter !== '') {
            $query->where('payment_status', $statusFilter);
        }

        $donations = $query->latest()->paginate(12)->withQueryString();

        return view('admin.donations.index', compact(
            'donations',
            'statusFilter',
            'counts',
            'verifiedTotal'
        ));
    }

    public function show(Donation $donation): View
    {
        $donation->load(['user', 'adoptionApplication.animal']);

        return view('admin.donations.show', compact('donation'));
    }

    public function verify(Donation $donation): RedirectResponse
    {
        $updated = DB::transaction(function () use ($donation): bool {
            $locked = Donation::where('id', $donation->id)->lockForUpdate()->firstOrFail();

            if ($locked->payment_status !== 'pending') {
                return false;
            }

            $locked->update(['payment_status' => 'verified']);

            return true;
        });

        if (! $updated) {
            return redirect()->route('admin.donations.show', $donation)
                ->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.donations.show', $donation)
            ->with('success', 'Donasi berhasil diverifikasi.');
    }

    public function reject(Donation $donation): RedirectResponse
    {
        $updated = DB::transaction(function () use ($donation): bool {
            $locked = Donation::where('id', $donation->id)->lockForUpdate()->firstOrFail();

            if ($locked->payment_status !== 'pending') {
                return false;
            }

            $locked->update(['payment_status' => 'rejected']);

            return true;
        });

        if (! $updated) {
            return redirect()->route('admin.donations.show', $donation)
                ->with('error', 'Donasi ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.donations.show', $donation)
            ->with('success', 'Bukti donasi ditolak.');
    }
}
