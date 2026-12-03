<?php

namespace Tests\Unit;

use App\Enums\JenisBayar;
use App\Enums\StatusTagihan;
use App\Exceptions\TagihanSudahLunasException;
use App\Exceptions\UangKurangException;
use App\Repositories\PembayaranRepository;
use App\Repositories\TagihanRepository;
use App\Services\PembayaranService;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

/**
 * Menguji fitur utama: membayar tagihan.
 */
class PembayaranServiceTest extends TestCase
{
    private string $folderSementara;
    private TagihanRepository $tagihanRepo;
    private PembayaranService $service;

    protected function setUp(): void
    {
        $this->folderSementara = sys_get_temp_dir() . '/kost-test-' . uniqid();
        $this->tagihanRepo = new TagihanRepository($this->folderSementara);

        $this->service = new PembayaranService(
            $this->tagihanRepo,
            new PembayaranRepository($this->folderSementara),
        );
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->folderSementara . '/*.json') ?: []);
        @rmdir($this->folderSementara);
    }

    public function test_bayar_transfer_telat_dua_hari_berhasil(): void
    {
        // T004 = tagihan A1 Desember 2026, Rp800.000, jatuh tempo 10 Desember
        $pembayaran = $this->service->bayar(
            'T004',
            JenisBayar::Transfer,
            820000,
            new DateTimeImmutable('2026-12-12'),
        );

        $data = $pembayaran->toArray();
        $this->assertSame(10000, $data['denda']);           // telat 2 hari x 5.000
        $this->assertSame(2500, $data['biaya_admin']);      // transfer
        $this->assertSame(812500, $data['total_bayar']);    // 800.000 + 10.000 + 2.500
        $this->assertSame(7500, $data['kembalian']);

        // Status tagihan di "database" (file JSON) ikut berubah jadi lunas
        $tagihan = $this->tagihanRepo->cariById('T004');
        $this->assertSame(StatusTagihan::Lunas, $tagihan->getStatus());
    }

    public function test_uang_kurang_ditolak_dan_tagihan_tetap_belum_lunas(): void
    {
        try {
            $this->service->bayar('T004', JenisBayar::Tunai, 700000, new DateTimeImmutable('2026-12-05'));
            $this->fail('Seharusnya muncul UangKurangException');
        } catch (UangKurangException $e) {
            // Exception membawa data berapa kekurangannya
            $this->assertSame(100000, $e->getKekurangan());
            $this->assertSame(800000, $e->getData()['total_harus_bayar']);
        }

        $tagihan = $this->tagihanRepo->cariById('T004');
        $this->assertSame(StatusTagihan::BelumLunas, $tagihan->getStatus());
    }

    public function test_tagihan_yang_sudah_lunas_tidak_bisa_dibayar_lagi(): void
    {
        // T001 di data dummy sudah lunas
        $this->expectException(TagihanSudahLunasException::class);

        $this->service->bayar('T001', JenisBayar::Tunai, 800000, new DateTimeImmutable('2026-12-01'));
    }
}
