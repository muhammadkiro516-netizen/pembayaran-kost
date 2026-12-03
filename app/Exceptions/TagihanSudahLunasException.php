<?php

namespace App\Exceptions;

/**
 * [SYARAT 5: Custom exception #2]
 *
 * Dilempar kalau user mencoba membayar tagihan yang sudah lunas.
 * Tujuannya supaya penghuni tidak bayar dua kali.
 *
 * Data yang dibawa: id tagihan dan periode tagihannya.
 */
class TagihanSudahLunasException extends KostException
{
    public function __construct(
        private string $idTagihan,
        private string $periode,
    ) {
        parent::__construct(
            "Tagihan {$idTagihan} untuk {$periode} sudah lunas, tidak perlu dibayar lagi",
            ['id_tagihan' => $idTagihan, 'periode' => $periode],
            422,
        );
    }

    public function getIdTagihan(): string
    {
        return $this->idTagihan;
    }
}
