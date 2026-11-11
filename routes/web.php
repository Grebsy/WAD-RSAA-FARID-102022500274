<?php

use App\Http\Controllers\MesinController;
use App\Http\Controllers\AuthController;

// Autentikasi Route
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Guest / Publik: Melihat daftar data (atau bisa diproteksi total jika guest sama sekali dilarang buka halaman modul)
Route::get('/', [MesinController::class, 'index']);
Route::get('/mesin', [MesinController::class, 'index'])->name('mesin.index');

// Hak Akses: Admin & Petugas (Lihat, Tambah, Ubah)
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/mesin/create', [MesinController::class, 'create'])->name('mesin.create');
    Route::post('/mesin', [MesinController::class, 'store'])->name('mesin.store');
    Route::get('/mesin/{mesin}/edit', [MesinController::class, 'edit'])->name('mesin.edit');
    Route::put('/mesin/{mesin}', [MesinController::class, 'update'])->name('mesin.update');
});

// Hak Akses: Khusus Admin (Hapus Data)
Route::delete('/mesin/{mesin}', [MesinController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('mesin.destroy');