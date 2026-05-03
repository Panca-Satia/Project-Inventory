<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('peminjaman', \App\Http\Controllers\PeminjamanController::class)->only(['index', 'create', 'store']);
    Route::post('/peminjaman/{id}/kembalikan', [\App\Http\Controllers\PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

    Route::middleware(['role:admin'])->group(function () {
        Route::post('/peminjaman/{id}/terima', [\App\Http\Controllers\PeminjamanController::class, 'terima'])->name('peminjaman.terima');
        Route::post('/peminjaman/{id}/tolak', [\App\Http\Controllers\PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');
        Route::resource('kategori', \App\Http\Controllers\KategoriController::class);
        Route::resource('barang', BarangController::class);
    });
});
