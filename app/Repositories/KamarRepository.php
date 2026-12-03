<?php

namespace App\Repositories;

use App\Models\Kamar;
use App\Models\KamarStandar;
use App\Models\KamarVip;

/**
 * Mengurus data kamar (file kamar.json).
 */
class KamarRepository extends JsonRepository
{
    protected function namaFile(): string
    {
        return 'kamar.json';
    }

    /**
     * Kalau tipe di JSON "vip", buat objek KamarVip.
     * Selain itu, buat objek KamarStandar.
     */
    protected function keObjek(array $baris): Kamar
    {
        if ($baris['tipe'] === 'vip') {
            return new KamarVip($baris['id'], $baris['lantai'], $baris['harga_dasar']);
        }

        return new KamarStandar($baris['id'], $baris['lantai'], $baris['harga_dasar']);
    }
}
