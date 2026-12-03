<?php

namespace App\CaraBayar;

use App\Interfaces\CaraBayar;

/**
 * Bayar lewat transfer bank. Biaya admin tetap Rp2.500,
 * berapa pun jumlah yang ditransfer.
 */
class BayarTransfer implements CaraBayar
{
    public const BIAYA_ADMIN = 2500;

    public function nama(): string
    {
        return 'Transfer Bank';
    }

    public function hitungBiayaAdmin(int $total): int
    {
        return self::BIAYA_ADMIN;
    }
}
