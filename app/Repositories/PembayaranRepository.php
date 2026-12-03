<?php

namespace App\Repositories;

use App\Enums\JenisBayar;
use App\Models\Pembayaran;

/**
 * Mengurus data riwayat pembayaran (file pembayaran.json).
 */
class PembayaranRepository extends JsonRepository
{
    protected function namaFile(): string
    {
        return 'pembayaran.json';
    }

    protected function keObjek(array $baris): Pembayaran
    {
        return new Pembayaran(
            $baris['id'],
            $baris['tagihan_id'],
            JenisBayar::from($baris['jenis_bayar']),
            $baris['jumlah_tagihan'],
            $baris['denda'],
            $baris['biaya_admin'],
            $baris['uang_diterima'],
            $baris['tanggal_bayar'],
        );
    }

    public function idBaru(): string
    {
        return $this->buatIdBaru('BYR');
    }
}
