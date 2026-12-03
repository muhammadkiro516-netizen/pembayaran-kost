<?php

use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\TagihanController;
use Illuminate\Support\Facades\Route;

/*
| Daftar endpoint API.
| Semua alamat di file ini otomatis diawali "/api".
| Contoh: Route::get('/kamar') bisa dibuka di http://localhost:8000/api/kamar
*/

// Kamar kost
Route::get('/kamar', [KamarController::class, 'index']);
Route::get('/kamar/{nomor}', [KamarController::class, 'show']);

// Penghuni kost
Route::get('/penghuni', [PenghuniController::class, 'index']);
Route::get('/penghuni/{id}', [PenghuniController::class, 'show']);

// Tagihan bulanan
Route::get('/tagihan', [TagihanController::class, 'index']);
Route::get('/tagihan/{id}', [TagihanController::class, 'show']);
Route::post('/tagihan', [TagihanController::class, 'store']);

// Membayar satu tagihan
Route::post('/tagihan/{id}/bayar', [PembayaranController::class, 'bayar']);

// Riwayat pembayaran
Route::get('/pembayaran', [PembayaranController::class, 'index']);
