<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\PerpusPinjamController;
use App\Http\Controllers\PerpusLaporanController;

Route::get('/', function () {
    return view('welcome');
});

// === PERTEMUAN 13: LABORATORIUM ===
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

// === PERTEMUAN 14, 15, 16, 17: E-PERPUSTAKAAN ===
Route::prefix('perpus')->group(function () {
    // Pertemuan 14: Register & Login
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // Pertemuan 15: Web Client API
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });

    // Pertemuan 16: Cek Pinjam (Error Handling)
    Route::get('/cek-pinjam/{kode}', [PerpusPinjamController::class, 'cekPinjam']);

    // Pertemuan 17: Laporan & Export
    Route::get('/laporan', [PerpusLaporanController::class, 'index']);
    Route::get('/laporan/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/laporan/excel', [PerpusLaporanController::class, 'exportExcel']);

    // Halaman wajib login (Pertemuan 14)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return '<h3>Halaman Kelola Buku (Khusus Pustakawan)</h3><p>Akses diterima.</p><a href="/perpus/dashboard">Kembali</a>';
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return '<h3>Halaman Peminjaman Buku (Khusus Anggota)</h3><p>Akses diterima.</p><a href="/perpus/dashboard">Kembali</a>';
        })->middleware('role:anggota');
    });
});