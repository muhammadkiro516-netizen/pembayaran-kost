<?php

namespace App\Models;

/**
 * [SYARAT 2: Pewarisan / Inheritance] (kelas induk)
 *
 * Kamar adalah kelas abstract, artinya tidak bisa dibuat langsung
 * dengan "new Kamar()". Yang bisa dibuat hanya anaknya:
 * - KamarStandar
 * - KamarVip
 *
 * Semua kamar pasti punya nomor, lantai, dan harga dasar (ditaruh di induk).
 * Tapi cara menghitung harga per bulan berbeda, jadi method
 * hargaPerBulan() dibuat abstract dan wajib diisi oleh anaknya.
 *
 * Catatan: folder app/Models di proyek ini berisi kelas PHP biasa,
 * bukan Eloquent, karena data kita disimpan di file JSON.
 */
abstract class Kamar
{
    public function __construct(
        protected string $nomor,
        protected int $lantai,
        protected int $hargaDasar,
    ) {
    }

    /** Wajib diisi oleh kelas anak. */
    abstract public function hargaPerBulan(): int;

    /** Wajib diisi oleh kelas anak, isinya "standar" atau "vip". */
    abstract public function tipe(): string;

    /** Daftar fasilitas kamar, juga diisi oleh kelas anak. */
    abstract public function fasilitas(): array;

    public function getId(): string
    {
        return $this->nomor;
    }

    public function getLantai(): int
    {
        return $this->lantai;
    }

    public function getHargaDasar(): int
    {
        return $this->hargaDasar;
    }

    /**
     * Mengubah objek menjadi array supaya bisa dikirim sebagai JSON.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->nomor,
            'tipe' => $this->tipe(),
            'lantai' => $this->lantai,
            'harga_dasar' => $this->hargaDasar,
            'harga_per_bulan' => $this->hargaPerBulan(),
            'fasilitas' => $this->fasilitas(),
        ];
    }
}
