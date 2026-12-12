<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\MahasiswaApiController;

Route::apiResource('buku', BukuApiController::class);
Route::apiResource('mahasiswa', MahasiswaApiController::class);