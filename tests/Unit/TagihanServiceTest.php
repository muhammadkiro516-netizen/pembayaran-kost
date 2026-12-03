<?php

namespace Tests\Unit;

use App\Exceptions\DataTidakDitemukanException;
use App\Exceptions\TagihanSudahAdaException;
use App\Repositories\KamarRepository;
use App\Repositories\PenghuniRepository;
use App\Repositories\TagihanRepository;
use App\Services\TagihanService;
use PHPUnit\Framework\TestCase;

/**
 * Menguji TagihanService bersama repository-nya.
 * Data disimpan di folder sementara, jadi data asli tidak berubah.
 */
class TagihanServiceTest extends TestCase
{
    private string $folderSementara;
    private TagihanService $service;

    protected function setUp(): void
    {
        $this->folderSementara = sys_get_temp_dir() . '/kost-test-' . uniqid();

        // Di sini kelihatan jelas Dependency Injection lewat constructor:
        // kita sendiri yang membuat repository lalu mengirimnya ke service.
        $this->service = new TagihanService(
            new TagihanRepository($this->folderSementara),
            new PenghuniRepository($this->folderSementara),
            new KamarRepository($this->folderSementara),
        );
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->folderSementara . '/*.json') ?: []);
        @rmdir($this->folderSementara);
    }

    public function test_buat_tagihan_baru_memakai_harga_kamar_vip(): void
    {
        // P005 tinggal di kamar B3 (VIP, harga dasar 1.200.000 + AC 150.000)
        $tagihan = $this->service->buatTagihan('P005', 12, 2026);

        $this->assertSame('T008', $tagihan->getId());
        $this->assertSame(1350000, $tagihan->getJumlah());
        $this->assertSame('B3', $tagihan->getNomorKamar());
    }

    public function test_tagihan_bulan_yang_sama_tidak_boleh_dobel(): void
    {
        // P001 sudah punya tagihan Desember 2026 (T004) di data dummy
        try {
            $this->service->buatTagihan('P001', 12, 2026);
            $this->fail('Seharusnya muncul TagihanSudahAdaException');
        } catch (TagihanSudahAdaException $e) {
            $this->assertSame('T004', $e->getIdTagihanLama());
            $this->assertSame('Desember 2026', $e->getData()['periode']);
        }
    }

    public function test_penghuni_yang_tidak_ada_ditolak(): void
    {
        try {
            $this->service->buatTagihan('P999', 1, 2027);
            $this->fail('Seharusnya muncul DataTidakDitemukanException');
        } catch (DataTidakDitemukanException $e) {
            $this->assertSame('penghuni', $e->getJenisData());
            $this->assertSame('P999', $e->getIdDicari());
            $this->assertSame(404, $e->getKodeHttp());
        }
    }
}
