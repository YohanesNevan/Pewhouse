<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $totalPengajuan = AdoptionApplication::where('user_id', $user->id)->count();
        $menunggu = AdoptionApplication::where('user_id', $user->id)->where('status', 'pending')->count();
        $disetujui = AdoptionApplication::where('user_id', $user->id)->whereIn('status', ['approved', 'completed'])->count();
        $ditolak = AdoptionApplication::where('user_id', $user->id)->where('status', 'rejected')->count();

        $recentApplications = AdoptionApplication::with('animal.category')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $activeAnimalIds = AdoptionApplication::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('animal_id')
            ->toArray();

        $availableAnimals = Animal::with('category')
            ->withCount(['adoptionApplications as pending_applications_count' => function ($query): void {
                $query->where('status', 'pending');
            }])
            ->where('status', 'available')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'ditolak',
            'recentApplications',
            'activeAnimalIds',
            'availableAnimals'
        ));
    }

    public function admin(): View
    {
        $totalAnimals = Animal::count();
        $availableAnimals = Animal::where('status', 'available')->count();
        $pendingAdoptions = AdoptionApplication::where('status', 'pending')->count();
        $verifiedDonationsTotal = (int) Donation::where('payment_status', 'verified')->sum('amount');
        $pendingDonations = Donation::where('payment_status', 'pending')->count();

        $recentAnimals = Animal::with('category')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalAnimals',
            'availableAnimals',
            'pendingAdoptions',
            'verifiedDonationsTotal',
            'pendingDonations',
            'recentAnimals'
        ));
    }
}
