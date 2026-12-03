<?php

namespace App\Services;

use App\Enums\StatusTagihan;
use App\Exceptions\DataTidakDitemukanException;
use App\Exceptions\TagihanSudahAdaException;
use App\Models\Periode;
use App\Models\Tagihan;
use App\Repositories\KamarRepository;
use App\Repositories\PenghuniRepository;
use App\Repositories\TagihanRepository;

/**
 * Service = tempat aturan bisnis (logika) tentang tagihan.
 * Service tidak menyimpan data sendiri; dia minta tolong ke repository.
 */
class TagihanService
{
    /**
     * [SYARAT 6: Dependency Injection lewat constructor]
     *
     * Kita tidak menulis "new TagihanRepository()" di dalam kelas ini.
     * Repository dikirim dari luar lewat constructor. Yang mengirim
     * adalah Laravel (Service Container) secara otomatis.
     * Saat unit test, kita yang mengirim repository dengan folder sementara.
     */
    public function __construct(
        private TagihanRepository $tagihanRepo,
        private PenghuniRepository $penghuniRepo,
        private KamarRepository $kamarRepo,
    ) {
    }

    /**
     * Daftar tagihan. Kalau $status diisi, hanya tampilkan status itu.
     */
    public function daftarTagihan(?StatusTagihan $status = null): array
    {
        if ($status === null) {
            return $this->tagihanRepo->semua();
        }

        return $this->tagihanRepo->cariByStatus($status);
    }

    public function cariTagihan(string $id): Tagihan
    {
        $tagihan = $this->tagihanRepo->cariById($id);

        if ($tagihan === null) {
            throw new DataTidakDitemukanException('tagihan', $id);
        }

        return $tagihan;
    }

    /**
     * Membuat tagihan bulanan baru untuk seorang penghuni.
     * Jumlah tagihan diambil otomatis dari harga kamar yang dia tempati.
     */
    public function buatTagihan(string $penghuniId, int $bulan, int $tahun): Tagihan
    {
        // 1. Pastikan penghuninya ada
        $penghuni = $this->penghuniRepo->cariById($penghuniId);
        if ($penghuni === null) {
            throw new DataTidakDitemukanException('penghuni', $penghuniId);
        }

        // 2. Pastikan kamarnya ada
        $kamar = $this->kamarRepo->cariById($penghuni->getNomorKamar());
        if ($kamar === null) {
            throw new DataTidakDitemukanException('kamar', $penghuni->getNomorKamar());
        }

        // 3. Satu penghuni hanya boleh punya satu tagihan per bulan
        $tagihanLama = $this->tagihanRepo->cariByPenghuniDanPeriode($penghuniId, $bulan, $tahun);
        if ($tagihanLama !== null) {
            $periode = new Periode($bulan, $tahun);
            throw new TagihanSudahAdaException($penghuniId, $periode->label(), $tagihanLama->getId());
        }

        // 4. Buat tagihan. hargaPerBulan() otomatis beda untuk kamar standar dan VIP
        $tagihan = new Tagihan(
            $this->tagihanRepo->idBaru(),
            $penghuniId,
            $kamar->getId(),
            $bulan,
            $tahun,
            $kamar->hargaPerBulan(),
        );

        $this->tagihanRepo->simpan($tagihan);

        return $tagihan;
    }
}
