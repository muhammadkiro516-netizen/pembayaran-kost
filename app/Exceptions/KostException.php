<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

/**
 * Induk (parent) dari semua exception buatan kita.
 *
 * Isinya hal-hal yang sama di semua error kita:
 * - pesan error
 * - data tambahan yang menjelaskan error-nya (SYARAT 5: exception membawa data)
 * - kode HTTP (404, 422, dan seterusnya)
 *
 * Anak-anaknya: DataTidakDitemukanException, TagihanSudahLunasException,
 * TagihanSudahAdaException, UangKurangException.
 */
abstract class KostException extends Exception
{
    public function __construct(
        string $pesan,
        protected array $data = [],
        protected int $kodeHttp = 400,
    ) {
        parent::__construct($pesan);
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function getKodeHttp(): int
    {
        return $this->kodeHttp;
    }

    /**
     * Laravel otomatis memanggil method render() saat exception ini
     * tidak ditangkap. Jadi controller tidak perlu try-catch,
     * user langsung dapat balasan JSON yang rapi.
     */
    public function render(): JsonResponse
    {
        return response()->json([
            'sukses' => false,
            'pesan' => $this->getMessage(),
            'data' => $this->data,
        ], $this->kodeHttp);
    }
}
