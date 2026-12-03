<?php

namespace App\Repositories;

use App\Models\Penghuni;

/**
 * Mengurus data penghuni (file penghuni.json).
 */
class PenghuniRepository extends JsonRepository
{
    protected function namaFile(): string
    {
        return 'penghuni.json';
    }

    protected function keObjek(array $baris): Penghuni
    {
        return new Penghuni(
            $baris['id'],
            $baris['nama'],
            $baris['no_hp'],
            $baris['nomor_kamar'],
            $baris['tanggal_masuk'],
        );
    }
}
