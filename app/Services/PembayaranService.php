<?php

namespace App\Services;

use App\Enums\JenisBayar;
use App\Exceptions\DataTidakDitemukanException;
use App\Exceptions\TagihanSudahLunasException;
use App\Exceptions\UangKurangException;
use App\Models\Pembayaran;
use App\Repositories\PembayaranRepository;
use App\Repositories\TagihanRepository;
use DateTimeImmutable;

/**
 * Service untuk proses membayar tagihan.
 * Ini fitur utama aplikasi, alurnya digambar di docs/sequence-bayar-tagihan.puml
 */
class PembayaranService
{
    /**
     * [SYARAT 6: Dependency Injection lewat constructor]
     */
    public function __construct(
        private TagihanRepository $tagihanRepo,
        private PembayaranRepository $pembayaranRepo,
    ) {
    }

    /**
     * Langkah-langkah membayar tagihan:
     * 1. cari tagihan
     * 2. cek belum lunas
     * 3. hitung denda (kalau telat) dan biaya admin (sesuai cara bayar)
     * 4. cek uangnya cukup
     * 5. ubah status tagihan jadi lunas, lalu simpan bukti pembayaran
     */
    public function bayar(
        string $tagihanId,
        JenisBayar $jenisBayar,
        int $uangDiterima,
        DateTimeImmutable $tanggalBayar,
    ): Pembayaran {
        // 1. Cari tagihan
        $tagihan = $this->tagihanRepo->cariById($tagihanId);
        if ($tagihan === null) {
            throw new DataTidakDitemukanException('tagihan', $tagihanId);
        }

        // 2. Tagihan yang sudah lunas tidak boleh dibayar lagi
        if (! $tagihan->getStatus()->bisaDibayar()) {
            throw new TagihanSudahLunasException($tagihan->getId(), $tagihan->getPeriode()->label());
        }

        // 3. Hitung denda dan biaya admin.
        // $caraBayar bertipe interface CaraBayar. Kita tidak peduli isinya
        // BayarTunai, BayarTransfer, atau BayarEwallet; cukup panggil method-nya.
        $denda = $tagihan->hitungDenda($tanggalBayar);
        $caraBayar = $jenisBayar->buatCaraBayar();
        $biayaAdmin = $caraBayar->hitungBiayaAdmin($tagihan->getJumlah() + $denda);
        $totalHarusBayar = $tagihan->getJumlah() + $denda + $biayaAdmin;

        // 4. Uang harus cukup
        if ($uangDiterima < $totalHarusBayar) {
            throw new UangKurangException($totalHarusBayar, $uangDiterima);
        }

        // 5. Simpan perubahan
        $tagihan->tandaiLunas();
        $this->tagihanRepo->simpan($tagihan);

        $pembayaran = new Pembayaran(
            $this->pembayaranRepo->idBaru(),
            $tagihan->getId(),
            $jenisBayar,
            $tagihan->getJumlah(),
            $denda,
            $biayaAdmin,
            $uangDiterima,
            $tanggalBayar->format('Y-m-d'),
        );
        $this->pembayaranRepo->simpan($pembayaran);

        return $pembayaran;
    }

    public function riwayat(): array
    {
        return $this->pembayaranRepo->semua();
    }
}
