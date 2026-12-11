<?php

use App\Http\Controllers\AdminAdoptionController;
use App\Http\Controllers\AdminDonationController;
use App\Http\Controllers\AdoptionController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Pengunjung (Guest / Public tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/animals', [HomeController::class, 'animals'])->name('public.animals.index');
Route::get('/animals/{animal}', [HomeController::class, 'showAnimal'])->name('public.animals.show');
Route::get('/about', [HomeController::class, 'about'])->name('public.about');

// Halaman Donasi Publik (Terbuka untuk Guest & Adopter)
Route::get('/donate', [DonationController::class, 'index'])->name('public.donations.index');
Route::post('/donate', [DonationController::class, 'store'])->name('public.donations.store');

// Dashboard User / Adopter (setelah login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile (semua user login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Khusus Adopter (Pengajuan Adopsi & Riwayat Donasi)
Route::middleware(['auth', 'role:adopter'])->group(function () {
    Route::redirect('/my-adoptions', '/adopter/adoptions')->name('my-adoptions');
    Route::get('/my-donations', [DonationController::class, 'myDonations'])->name('adopter.donations.index');

    Route::prefix('adopter')->name('adopter.')->group(function () {
        Route::get('/adoptions/{adoption}/thanks', [AdoptionController::class, 'thanks'])->name('adoptions.thanks');
        Route::resource('adoptions', AdoptionController::class);
    });
});

// Khusus Admin (Dashboard, CRUD Hewan, Screening Adopsi, Verifikasi Donasi)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('animals', AnimalController::class)->except(['show']);

    Route::get('/adoptions', [AdminAdoptionController::class, 'index'])->name('adoptions.index');
    Route::get('/adoptions/{adoption}', [AdminAdoptionController::class, 'show'])->name('adoptions.show');
    Route::patch('/adoptions/{adoption}/approve', [AdminAdoptionController::class, 'approve'])->name('adoptions.approve');
    Route::patch('/adoptions/{adoption}/reject', [AdminAdoptionController::class, 'reject'])->name('adoptions.reject');
    Route::patch('/adoptions/{adoption}/complete', [AdminAdoptionController::class, 'complete'])->name('adoptions.complete');

    Route::get('/donations', [AdminDonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/{donation}', [AdminDonationController::class, 'show'])->name('donations.show');
    Route::patch('/donations/{donation}/verify', [AdminDonationController::class, 'verify'])->name('donations.verify');
    Route::patch('/donations/{donation}/reject', [AdminDonationController::class, 'reject'])->name('donations.reject');
});

require __DIR__.'/auth.php';
