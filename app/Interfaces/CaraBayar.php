<?php

namespace App\Interfaces;

/**
 * [SYARAT 3: Interface kontrak]
 *
 * Interface itu seperti "surat perjanjian". Kelas yang memakai interface ini
 * WAJIB punya dua method di bawah. Isinya boleh beda-beda.
 *
 * Yang memakai (implements) interface ini ada 3 kelas:
 * BayarTunai, BayarTransfer, dan BayarEwallet (folder app/CaraBayar).
 */
interface CaraBayar
{
    /**
     * Nama cara bayar, misalnya "Transfer Bank".
     */
    public function nama(): string;

    /**
     * Menghitung biaya admin dari total yang harus dibayar.
     */
    public function hitungBiayaAdmin(int $total): int;
}
