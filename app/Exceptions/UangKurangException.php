<?php

namespace App\Exceptions;

/**
 * [SYARAT 5: Custom exception #4]
 *
 * Dilempar kalau uang yang dibayarkan kurang dari total yang harus dibayar.
 *
 * Data yang dibawa: total yang harus dibayar, uang yang diterima,
 * dan berapa kekurangannya. Jadi user langsung tahu harus tambah berapa.
 */
class UangKurangException extends KostException
{
    public function __construct(
        private int $totalHarusBayar,
        private int $uangDiterima,
    ) {
        $kekurangan = $totalHarusBayar - $uangDiterima;

        parent::__construct(
            'Uang yang dibayarkan kurang Rp' . number_format($kekurangan, 0, ',', '.'),
            [
                'total_harus_bayar' => $totalHarusBayar,
                'uang_diterima' => $uangDiterima,
                'kekurangan' => $kekurangan,
            ],
            422,
        );
    }

    public function getKekurangan(): int
    {
        return $this->totalHarusBayar - $this->uangDiterima;
    }
}
