<?php

namespace App\Http\Controllers;

use App\Enums\StatusTagihan;
use App\Services\TagihanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function __construct(private TagihanService $tagihanService)
    {
    }

    // GET /api/tagihan
    // GET /api/tagihan?status=belum_lunas
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'nullable|in:belum_lunas,lunas',
        ]);

        // tryFrom(): ubah teks jadi enum, kalau kosong hasilnya null
        $status = StatusTagihan::tryFrom((string) $request->query('status'));
        $daftarTagihan = $this->tagihanService->daftarTagihan($status);

        return $this->berhasil($this->keArray($daftarTagihan), 'Daftar tagihan');
    }

    // GET /api/tagihan/{id}
    public function show(string $id): JsonResponse
    {
        $tagihan = $this->tagihanService->cariTagihan($id);

        return $this->berhasil($tagihan->toArray(), "Detail tagihan {$id}");
    }

    // POST /api/tagihan
    // Body JSON: { "penghuni_id": "P003", "bulan": 1, "tahun": 2027 }
    public function store(Request $request): JsonResponse
    {
        // Cek input dulu. Kalau salah, Laravel otomatis membalas error 422
        $input = $request->validate([
            'penghuni_id' => 'required|string',
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|between:2020,2100',
        ]);

        $tagihan = $this->tagihanService->buatTagihan(
            $input['penghuni_id'],
            (int) $input['bulan'],
            (int) $input['tahun'],
        );

        return $this->berhasil($tagihan->toArray(), 'Tagihan baru berhasil dibuat', 201);
    }
}
