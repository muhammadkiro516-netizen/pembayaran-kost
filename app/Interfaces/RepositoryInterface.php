<?php

namespace App\Interfaces;

/**
 * [SYARAT 6: Repository Pattern] (kontraknya)
 *
 * Repository = kelas yang tugasnya HANYA mengurus penyimpanan data
 * (ambil, cari, simpan). Service dan controller tidak perlu tahu
 * datanya disimpan di mana; mereka cukup panggil method di bawah ini.
 *
 * Kalau suatu hari data mau dipindah ke MySQL, yang diubah cukup
 * repository-nya saja, service dan controller tidak perlu disentuh.
 */
interface RepositoryInterface
{
    /** Mengambil semua data. */
    public function semua(): array;

    /** Mencari satu data berdasarkan id. Kalau tidak ada, hasilnya null. */
    public function cariById(string $id): ?object;

    /** Menyimpan data baru, atau mengganti data lama yang id-nya sama. */
    public function simpan(object $objek): void;
}
