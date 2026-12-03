<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

/**
 * Induk semua controller.
 * Isinya satu fungsi bantu supaya bentuk respons JSON selalu sama:
 * { "sukses": true, "pesan": "...", "data": ... }
 */
abstract class Controller
{
    protected function berhasil(mixed $data, string $pesan = 'Berhasil', int $kodeHttp = 200): JsonResponse
    {
        return response()->json([
            'sukses' => true,
            'pesan' => $pesan,
            'data' => $data,
        ], $kodeHttp);
    }

    /**
     * Mengubah daftar objek menjadi daftar array (supaya bisa jadi JSON).
     */
    protected function keArray(array $daftarObjek): array
    {
        return array_map(fn ($objek) => $objek->toArray(), $daftarObjek);
    }
}
