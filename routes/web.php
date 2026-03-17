<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AuthController;

// Route API Authentication
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/user', [AuthController::class, 'getUser']);
Route::post('/change-password', [AuthController::class, 'changePassword']); // <-- Rute Baru

// Route API Data (Tambahan proteksi, harus login baru bisa akses data)
Route::get('/api/pesanan', [PesananController::class, 'index']);
Route::post('/api/pesanan', [PesananController::class, 'store']);

// JALUR UTAMA VUE (Biar Vue Router yang atur halaman)
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');