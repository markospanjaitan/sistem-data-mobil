<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Import Controller Tambahan
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\CarController;       
use App\Http\Controllers\CatalogController; // <--- Import Controller Katalog

// ---------------------------------------------------------------------
// HALAMAN UTAMA / KATALOG PUBLIK
// Menggantikan halaman 'welcome' bawaan Laravel
// ---------------------------------------------------------------------
Route::get('/', [CatalogController::class, 'index'])->name('catalog');


// ---------------------------------------------------------------------
// DASHBOARD (Hanya bisa diakses setelah Login)
// Logika Admin vs User ada di dalam DashboardController
// ---------------------------------------------------------------------
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// ---------------------------------------------------------------------
// ROUTE GRUP (Harus Login)
// ---------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    // Route Profile Bawaan Laravel Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route Resource untuk Mobil (CRUD Admin & Detail User)
    Route::resource('cars', CarController::class);
});

require __DIR__.'/auth.php';