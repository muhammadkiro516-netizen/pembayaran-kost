<?php

namespace App\CaraBayar;

use App\Interfaces\CaraBayar;

/**
 * Bayar lewat e-wallet (contoh: OVO, DANA, GoPay).
 * Biaya admin 1% dari total, tapi paling sedikit Rp1.000.
 */
class BayarEwallet implements CaraBayar
{
    public const PERSEN_ADMIN = 1;
    public const ADMIN_MINIMAL = 1000;

    public function nama(): string
    {
        return 'E-Wallet';
    }

    public function hitungBiayaAdmin(int $total): int
    {
        $biaya = intdiv($total * self::PERSEN_ADMIN, 100);

        // max() mengambil angka yang paling besar,
        // jadi biaya admin tidak akan kurang dari Rp1.000
        return max($biaya, self::ADMIN_MINIMAL);
    }
}
