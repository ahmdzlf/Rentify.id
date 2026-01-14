<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KostController;

/*
|--------------------------------------------------------------------------
| ROUTE PUBLIK (Tidak Perlu Login)
|--------------------------------------------------------------------------
*/

// Halaman Home & Kost untuk User
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kost/{id}', [HomeController::class, 'show'])->name('kost.detail');
Route::get('/cari-kost', [HomeController::class, 'search'])->name('kost.search');

/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (Perlu Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Data Kamar - CRUD Kost
    Route::get('/data-kamar', [KostController::class, 'index'])->name('kost.index');
    Route::get('/data-kamar/create', [KostController::class, 'create'])->name('kost.create');
    Route::post('/data-kamar', [KostController::class, 'store'])->name('kost.store');
    Route::get('/data-kamar/{kost}/edit', [KostController::class, 'edit'])->name('kost.edit');
    Route::put('/data-kamar/{kost}', [KostController::class, 'update'])->name('kost.update');
    Route::delete('/data-kamar/{kost}', [KostController::class, 'destroy'])->name('kost.destroy');
    
    // Delete Photo
    Route::delete('/kost/photo/{id}', [KostController::class, 'deletePhoto'])->name('kost.photo.delete');
    
    // Data Penyewa
    Route::get('/data-penyewa', function() {
        return view('admin.penyewa.index');
    })->name('penyewa.index');
    
    // Profile (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Route Authentication dari Laravel Breeze
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('home');
});