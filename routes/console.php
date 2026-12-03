<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

// Perintah tambahan: php artisan kost:reset
// Gunanya mengembalikan data ke kondisi awal (data dummy) sebelum demo.
// Caranya: hapus folder storage/app/data. Nanti repository akan menyalin
// ulang data awal dari folder database/data secara otomatis.
Artisan::command('kost:reset', function () {
    File::deleteDirectory(storage_path('app/data'));
    $this->info('Data kost sudah dikembalikan ke data awal.');
})->purpose('Mengembalikan data kost ke data dummy awal');
