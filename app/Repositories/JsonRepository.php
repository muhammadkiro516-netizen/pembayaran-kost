<?php

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;

/**
 * Induk dari semua repository di proyek ini.
 *
 * Data kita disimpan di file JSON, bukan database, supaya proyek
 * bisa langsung jalan di laptop mana pun tanpa setting MySQL.
 *
 * Alur file data:
 * - database/data/*.json   = data dummy awal buatan kelompok (tidak pernah diubah)
 * - storage/app/data/*.json = data yang dipakai saat aplikasi jalan
 * Pertama kali dibaca, file dari database/data disalin ke storage/app/data.
 *
 * Kelas anak cukup mengisi dua hal: nama file dan cara mengubah
 * baris JSON menjadi objek.
 */
abstract class JsonRepository implements RepositoryInterface
{
    private string $folder;

    /**
     * $folder boleh dikosongkan. Kalau kosong, dipakai storage/app/data.
     * Unit test mengisi $folder dengan folder sementara, supaya
     * data asli tidak ikut berubah waktu testing.
     */
    public function __construct(?string $folder = null)
    {
        $this->folder = $folder ?? storage_path('app/data');
    }

    /** Contoh isi: "kamar.json" */
    abstract protected function namaFile(): string;

    /** Mengubah satu baris data JSON (array) menjadi objek. */
    abstract protected function keObjek(array $baris): object;

    public function semua(): array
    {
        $hasil = [];
        foreach ($this->bacaFile() as $baris) {
            $hasil[] = $this->keObjek($baris);
        }

        return $hasil;
    }

    public function cariById(string $id): ?object
    {
        foreach ($this->semua() as $objek) {
            if ($objek->getId() === $id) {
                return $objek;
            }
        }

        return null;
    }

    public function simpan(object $objek): void
    {
        $semuaBaris = $this->bacaFile();
        $barisBaru = $objek->toArray();

        // Kalau id sudah ada, ganti datanya (update)
        foreach ($semuaBaris as $i => $baris) {
            if ($baris['id'] === $objek->getId()) {
                $semuaBaris[$i] = $barisBaru;
                $this->tulisFile($semuaBaris);

                return;
            }
        }

        // Kalau id belum ada, tambahkan di paling bawah (insert)
        $semuaBaris[] = $barisBaru;
        $this->tulisFile($semuaBaris);
    }

    /**
     * Membuat id baru. Contoh: data ada 7, awalan "T", hasilnya "T008".
     */
    protected function buatIdBaru(string $awalan): string
    {
        $nomor = count($this->bacaFile()) + 1;

        return $awalan . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
    }

    private function lokasiFile(): string
    {
        return $this->folder . DIRECTORY_SEPARATOR . $this->namaFile();
    }

    private function bacaFile(): array
    {
        if (! file_exists($this->lokasiFile())) {
            $this->salinDataAwal();
        }

        $isi = file_get_contents($this->lokasiFile());

        // json_decode(..., true) mengubah teks JSON menjadi array PHP
        return json_decode($isi, true) ?? [];
    }

    private function tulisFile(array $semuaBaris): void
    {
        file_put_contents(
            $this->lokasiFile(),
            json_encode($semuaBaris, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    private function salinDataAwal(): void
    {
        if (! is_dir($this->folder)) {
            mkdir($this->folder, 0777, true);
        }

        // dirname(__DIR__, 2) = folder utama proyek
        $fileAwal = dirname(__DIR__, 2) . '/database/data/' . $this->namaFile();
        copy($fileAwal, $this->lokasiFile());
    }
}
