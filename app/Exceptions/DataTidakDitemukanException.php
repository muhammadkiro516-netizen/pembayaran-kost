<?php

namespace App\Exceptions;

/**
 * [SYARAT 5: Custom exception #1]
 *
 * Dilempar kalau data yang dicari tidak ada.
 * Contoh: GET /api/tagihan/T999 padahal T999 tidak ada.
 *
 * Data yang dibawa: jenis data apa yang dicari, dan id-nya berapa.
 */
class DataTidakDitemukanException extends KostException
{
    public function __construct(
        private string $jenisData,
        private string $idDicari,
    ) {
        parent::__construct(
            "Data {$jenisData} dengan id {$idDicari} tidak ditemukan",
            ['jenis_data' => $jenisData, 'id_dicari' => $idDicari],
            404,
        );
    }

    public function getJenisData(): string
    {
        return $this->jenisData;
    }

    public function getIdDicari(): string
    {
        return $this->idDicari;
    }
}
