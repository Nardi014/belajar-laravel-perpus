<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\PerpusPinjamController;
use App\Http\Controllers\PerpusLaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KeamananController;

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
   // === LATIHAN PERTEMUAN 14: PORTAL AKADEMIK MULTI-ROLE ===
   Route::get('/register', [AuthController::class, 'tampilRegister']);
   Route::post('/register', [AuthController::class, 'prosesRegister']);
   Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
   Route::post('/login', [AuthController::class, 'prosesLogin']);

   Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});
   // === LATIHAN PERTEMUAN 15: KONSUMEN RESTFUL API MAHASISWA ===
   Route::get('/client_mahasiswa', function () {
    return view('client_mahasiswa');
});
  // === LATIHAN PERTEMUAN 16: KALKULATOR IP & ERROR HANDLING ===
  Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});
  // === LATIHAN PERTEMUAN 17: LAPORAN KAS HIMPUNAN ===
  Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});
  // === LATIHAN PERTEMUAN 18: HALAMAN KONTAK KAMPUS ===
   Route::get('/kontak', function () {
    return view('kontak');
});
  // === LATIHAN PERTEMUAN 19: LAB KEAMANAN WEB (XSS & SQL INJECTION) ===
  Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});