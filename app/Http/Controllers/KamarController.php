<?php

namespace App\Http\Controllers;

use App\Exceptions\DataTidakDitemukanException;
use App\Repositories\KamarRepository;
use Illuminate\Http\JsonResponse;

/**
 * Controller = penerima request dari user, lalu mengembalikan JSON.
 * Controller tidak boleh berisi logika rumit; cukup terima, teruskan, balas.
 */
class KamarController extends Controller
{
    // Dependency Injection: KamarRepository dikirim otomatis oleh Laravel
    public function __construct(private KamarRepository $kamarRepo)
    {
    }

    // GET /api/kamar
    public function index(): JsonResponse
    {
        $daftarKamar = $this->kamarRepo->semua();

        return $this->berhasil($this->keArray($daftarKamar), 'Daftar kamar kost');
    }

    // GET /api/kamar/{nomor}
    public function show(string $nomor): JsonResponse
    {
        $kamar = $this->kamarRepo->cariById($nomor);

        if ($kamar === null) {
            throw new DataTidakDitemukanException('kamar', $nomor);
        }

        return $this->berhasil($kamar->toArray(), "Detail kamar {$nomor}");
    }
}
