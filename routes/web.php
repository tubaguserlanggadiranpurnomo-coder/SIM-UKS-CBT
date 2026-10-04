<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;

Route::get('/', function () { return view('welcome'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Group Route untuk SISWA
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'indexSiswa'])->name('dashboard');
    Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
});

// Group Route untuk PETUGAS UKS
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'indexPetugas'])->name('dashboard');
    Route::get('/kunjungan', [KunjunganController::class, 'indexPetugas'])->name('kunjungan.index');
    Route::put('/kunjungan/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungan.update');
    Route::get('/kunjungan/{id}/cetak', [KunjunganController::class, 'cetak'])->name('kunjungan.cetak');
    
    // CRUD Obat Master
    Route::resource('obat', ObatController::class);
});