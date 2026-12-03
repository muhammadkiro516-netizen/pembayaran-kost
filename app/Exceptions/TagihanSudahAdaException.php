<?php

namespace App\Exceptions;

/**
 * [SYARAT 5: Custom exception #3]
 *
 * Dilempar kalau admin membuat tagihan untuk penghuni dan bulan yang sama
 * dua kali. Satu penghuni hanya boleh punya satu tagihan per bulan.
 *
 * Data yang dibawa: id penghuni, periode, dan id tagihan yang sudah ada.
 */
class TagihanSudahAdaException extends KostException
{
    public function __construct(
        private string $idPenghuni,
        private string $periode,
        private string $idTagihanLama,
    ) {
        parent::__construct(
            "Penghuni {$idPenghuni} sudah punya tagihan untuk {$periode}",
            [
                'id_penghuni' => $idPenghuni,
                'periode' => $periode,
                'id_tagihan_yang_sudah_ada' => $idTagihanLama,
            ],
            422,
        );
    }

    public function getIdTagihanLama(): string
    {
        return $this->idTagihanLama;
    }
}
