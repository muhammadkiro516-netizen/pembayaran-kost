<?php

namespace App\Http\Controllers;

use App\Exceptions\DataTidakDitemukanException;
use App\Repositories\PenghuniRepository;
use Illuminate\Http\JsonResponse;

class PenghuniController extends Controller
{
    public function __construct(private PenghuniRepository $penghuniRepo)
    {
    }

    // GET /api/penghuni
    public function index(): JsonResponse
    {
        $daftarPenghuni = $this->penghuniRepo->semua();

        return $this->berhasil($this->keArray($daftarPenghuni), 'Daftar penghuni kost');
    }

    // GET /api/penghuni/{id}
    public function show(string $id): JsonResponse
    {
        $penghuni = $this->penghuniRepo->cariById($id);

        if ($penghuni === null) {
            throw new DataTidakDitemukanException('penghuni', $id);
        }

        return $this->berhasil($penghuni->toArray(), "Detail penghuni {$id}");
    }
}
