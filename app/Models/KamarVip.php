<?php

namespace App\Models;

/**
 * [SYARAT 2: Pewarisan] (kelas anak #2)
 *
 * Kamar VIP punya AC dan kamar mandi dalam.
 * Karena ada AC, harga per bulan = harga dasar + biaya AC.
 *
 * Inilah contoh polymorphism: method hargaPerBulan() namanya sama
 * dengan di KamarStandar, tapi hasil hitungannya berbeda.
 */
class KamarVip extends Kamar
{
    public const BIAYA_AC = 150000;

    public function hargaPerBulan(): int
    {
        return $this->hargaDasar + self::BIAYA_AC;
    }

    public function tipe(): string
    {
        return 'vip';
    }

    public function fasilitas(): array
    {
        return ['Kasur', 'Lemari', 'Meja belajar', 'AC', 'Kamar mandi dalam'];
    }
}
