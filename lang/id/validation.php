<?php

// Pesan error validasi dalam Bahasa Indonesia.
// Dipakai karena APP_LOCALE=id di file .env
// Hanya aturan yang kita pakai saja yang diterjemahkan.

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'integer' => 'Kolom :attribute harus berupa angka bulat.',
    'in' => 'Pilihan :attribute tidak valid.',
    'between' => [
        'numeric' => 'Kolom :attribute harus di antara :min sampai :max.',
    ],
    'min' => [
        'numeric' => 'Kolom :attribute minimal :min.',
    ],
    'date_format' => 'Kolom :attribute harus berformat :format (contoh 2026-12-13).',

    'attributes' => [
        'jenis_bayar' => 'jenis bayar',
        'uang_diterima' => 'uang diterima',
        'tanggal_bayar' => 'tanggal bayar',
        'penghuni_id' => 'id penghuni',
    ],
];
