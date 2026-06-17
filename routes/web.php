<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarController;
use App\Models\Car; // Model Car untuk Dashboard
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. ROUTE HALAMAN UTAMA (Landing Page) ---
Route::get('/', function () {
    return view('welcome');
});

// --- 2. ROUTE PUBLIK (Bisa diakses tanpa login) ---
Route::controller(CarController::class)->group(function () {
    Route::get('/katalog', 'publicCatalog')->name('public.catalog');
    Route::get('/katalog/{id}', 'publicDetail')->name('public.detail');
    Route::get('/highlights', 'publicHighlights')->name('public.highlights');
    Route::get('/fitur', 'publicFeatures')->name('public.features');
});

// --- 3. GROUP ROUTE KHUSUS ADMIN (Dashboard & CRUD) ---
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () {
        $cars = Car::all(); 
        return view('dashboard', compact('cars'));
    })->name('dashboard');

    // --- BARIS YANG ANDA MINTA DIMASUKKAN DI SINI ---
    // Ini memastikan route update manual Anda terdaftar dan terlindungi admin
    Route::put('/cars/{id}', [CarController::class, 'update'])->name('cars.update');

    // CRUD Mobil (Otomatis mencakup index, create, store, show, edit, update, destroy)
    Route::resource('cars', CarController::class)->except(['update']); 
    // Note: except update ditambahkan agar tidak bentrok dengan route manual di atas
});

// --- 4. GROUP ROUTE USER LOGIN (Admin & User Biasa) ---
Route::middleware('auth')->group(function () {
    
    // Route Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Route Update Password
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

// Memuat route auth bawaan Laravel (Login, Register, dll)
require __DIR__.'/auth.php';