<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AnimalController;
use App\Models\Animal;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

// Halaman Landing Page (Guest / Public)
Route::get('/', function () {
    $categories = Category::withCount(['animals' => function ($query) {
        $query->where('status', 'available');
    }])->get();

    $animals = Animal::with('category')
        ->where('status', 'available')
        ->latest()
        ->take(6)
        ->get();

    return view('public.home', compact('categories', 'animals'));
})->name('home');

// Halaman Katalog Hewan
Route::get('/animals', function () {
    $categories = Category::all();
    $animals = Animal::with('category')
        ->when(request('category'), function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->latest()
        ->paginate(9);

    return view('public.animals.index', compact('categories', 'animals'));
})->name('public.animals.index');

// Halaman Detail Hewan
Route::get('/animals/{animal}', function (Animal $animal) {
    $animal->load('category');
    return view('public.animals.show', compact('animal'));
})->name('public.animals.show');

// Halaman Tentang Kami
Route::view('/about', 'public.about')->name('public.about');

// Halaman Donasi Publik
Route::view('/donate', 'public.donations.index')->name('public.donations.index');

// Route Bawaan Breeze (Jangan diubah)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route untuk Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('animals', AnimalController::class)->except(['show']);
});

require __DIR__.'/auth.php';