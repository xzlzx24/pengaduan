<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Landing Page - Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard - Redirect berdasarkan role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.index');
    }
    return redirect()->route('laporan.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes untuk Warga (User biasa)
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Laporan (CRUD untuk warga)
    Route::resource('laporan', LaporanController::class)->except(['edit', 'update']);
});

// Routes untuk Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/laporan/{laporan}', [AdminController::class, 'show'])->name('show');
    Route::patch('/laporan/{laporan}/status', [AdminController::class, 'updateStatus'])->name('updateStatus');
    Route::post('/laporan/{laporan}/tanggapan', [AdminController::class, 'storeTanggapan'])->name('storeTanggapan');
    Route::delete('/laporan/{laporan}', [AdminController::class, 'destroy'])->name('destroy');
});

require __DIR__.'/auth.php';
