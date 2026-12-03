<?php

namespace App\Models;

use App\Enums\JenisBayar;

/**
 * Bukti pembayaran (seperti struk).
 * Dibuat oleh PembayaranService setiap kali tagihan berhasil dibayar.
 */
class Pembayaran
{
    public function __construct(
        private string $id,
        private string $tagihanId,
        private JenisBayar $jenisBayar,
        private int $jumlahTagihan,
        private int $denda,
        private int $biayaAdmin,
        private int $uangDiterima,
        private string $tanggalBayar,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTagihanId(): string
    {
        return $this->tagihanId;
    }

    /** Total = tagihan + denda + biaya admin */
    public function totalBayar(): int
    {
        return $this->jumlahTagihan + $this->denda + $this->biayaAdmin;
    }

    public function kembalian(): int
    {
        return $this->uangDiterima - $this->totalBayar();
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tagihan_id' => $this->tagihanId,
            'jenis_bayar' => $this->jenisBayar->value,
            'jumlah_tagihan' => $this->jumlahTagihan,
            'denda' => $this->denda,
            'biaya_admin' => $this->biayaAdmin,
            'total_bayar' => $this->totalBayar(),
            'uang_diterima' => $this->uangDiterima,
            'kembalian' => $this->kembalian(),
            'tanggal_bayar' => $this->tanggalBayar,
        ];
    }
}
