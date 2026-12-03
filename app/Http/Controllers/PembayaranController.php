<?php

namespace App\Http\Controllers;

use App\Enums\JenisBayar;
use App\Services\PembayaranService;
use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct(private PembayaranService $pembayaranService)
    {
    }

    // GET /api/pembayaran
    public function index(): JsonResponse
    {
        $riwayat = $this->pembayaranService->riwayat();

        return $this->berhasil($this->keArray($riwayat), 'Riwayat pembayaran');
    }

    // POST /api/tagihan/{id}/bayar
    // Body JSON: { "jenis_bayar": "tunai", "uang_diterima": 900000, "tanggal_bayar": "2026-12-13" }
    public function bayar(Request $request, string $id): JsonResponse
    {
        $input = $request->validate([
            'jenis_bayar' => 'required|in:tunai,transfer,ewallet',
            'uang_diterima' => 'required|integer|min:1',
            // tanggal_bayar boleh kosong, nanti dipakai tanggal hari ini
            'tanggal_bayar' => 'nullable|date_format:Y-m-d',
        ]);

        $tanggalBayar = new DateTimeImmutable($input['tanggal_bayar'] ?? 'today');

        $pembayaran = $this->pembayaranService->bayar(
            $id,
            JenisBayar::from($input['jenis_bayar']),
            (int) $input['uang_diterima'],
            $tanggalBayar,
        );

        return $this->berhasil($pembayaran->toArray(), 'Pembayaran berhasil, tagihan sudah lunas', 201);
    }
}
