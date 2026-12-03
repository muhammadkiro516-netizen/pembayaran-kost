<?php

use Illuminate\Support\Facades\Route;

// Halaman depan. Karena proyek ini tidak punya tampilan (No UI),
// kita cukup membalas JSON berisi daftar endpoint yang tersedia.
Route::get('/', function () {
    return response()->json([
        'aplikasi' => 'API Sistem Manajemen Pembayaran Kost',
        'kelompok' => 'Kelompok 10 - Muhammad Salman Al Farisi & Vika Elda Lestari',
        'endpoint' => [
            'GET  /api/kamar',
            'GET  /api/kamar/{nomor}',
            'GET  /api/penghuni',
            'GET  /api/penghuni/{id}',
            'GET  /api/tagihan?status=belum_lunas',
            'GET  /api/tagihan/{id}',
            'POST /api/tagihan',
            'POST /api/tagihan/{id}/bayar',
            'GET  /api/pembayaran',
        ],
    ]);
});
