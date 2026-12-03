<?php

namespace App\Models;

/**
 * [SYARAT 2: Pewarisan] (kelas anak #1)
 *
 * Kamar biasa. "extends Kamar" artinya KamarStandar mewarisi
 * semua isi kelas Kamar (nomor, lantai, harga dasar, toArray).
 *
 * Harganya sama dengan harga dasar, tanpa tambahan apa pun.
 */
class KamarStandar extends Kamar
{
    public function hargaPerBulan(): int
    {
        return $this->hargaDasar;
    }

    public function tipe(): string
    {
        return 'standar';
    }

    public function fasilitas(): array
    {
        return ['Kasur', 'Lemari', 'Meja belajar', 'Kipas angin'];
    }
}
