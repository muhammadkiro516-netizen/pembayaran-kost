<?php

namespace App\Repositories;

use App\Enums\StatusTagihan;
use App\Models\Tagihan;

/**
 * Mengurus data tagihan (file tagihan.json).
 */
class TagihanRepository extends JsonRepository
{
    protected function namaFile(): string
    {
        return 'tagihan.json';
    }

    protected function keObjek(array $baris): Tagihan
    {
        return new Tagihan(
            $baris['id'],
            $baris['penghuni_id'],
            $baris['nomor_kamar'],
            $baris['bulan'],
            $baris['tahun'],
            $baris['jumlah'],
            // from() mengubah teks "lunas" menjadi StatusTagihan::Lunas
            StatusTagihan::from($baris['status']),
        );
    }

    /** Ambil tagihan yang statusnya tertentu saja. */
    public function cariByStatus(StatusTagihan $status): array
    {
        return array_values(array_filter(
            $this->semua(),
            fn (Tagihan $tagihan) => $tagihan->getStatus() === $status
        ));
    }

    /** Cari tagihan milik penghuni tertentu di bulan dan tahun tertentu. */
    public function cariByPenghuniDanPeriode(string $penghuniId, int $bulan, int $tahun): ?Tagihan
    {
        foreach ($this->semua() as $tagihan) {
            $periode = $tagihan->getPeriode();
            if ($tagihan->getPenghuniId() === $penghuniId
                && $periode->getBulan() === $bulan
                && $periode->getTahun() === $tahun) {
                return $tagihan;
            }
        }

        return null;
    }

    public function idBaru(): string
    {
        return $this->buatIdBaru('T');
    }
}
