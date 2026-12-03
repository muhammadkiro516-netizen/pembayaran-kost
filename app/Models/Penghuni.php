<?php

namespace App\Models;

/**
 * Orang yang tinggal di kost.
 * Setiap penghuni menempati satu kamar (disimpan nomor kamarnya).
 */
class Penghuni
{
    public function __construct(
        private string $id,
        private string $nama,
        private string $noHp,
        private string $nomorKamar,
        private string $tanggalMasuk,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNomorKamar(): string
    {
        return $this->nomorKamar;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'no_hp' => $this->noHp,
            'nomor_kamar' => $this->nomorKamar,
            'tanggal_masuk' => $this->tanggalMasuk,
        ];
    }
}
