<?php

namespace App\CaraBayar;

use App\Interfaces\CaraBayar;

/**
 * Bayar tunai langsung ke pemilik kost. Tidak ada biaya admin.
 */
class BayarTunai implements CaraBayar
{
    public function nama(): string
    {
        return 'Tunai';
    }

    public function hitungBiayaAdmin(int $total): int
    {
        return 0;
    }
}
