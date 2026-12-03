<?php

namespace Tests\Unit;

use App\Enums\StatusTagihan;
use App\Exceptions\TagihanSudahLunasException;
use App\Models\Tagihan;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Menguji kelas Tagihan dan Periode (komposisi).
 */
class TagihanTest extends TestCase
{
    private function buatTagihanDesember(): Tagihan
    {
        return new Tagihan('T100', 'P001', 'A1', 12, 2026, 800000);
    }

    public function test_tagihan_otomatis_punya_periode_dan_jatuh_tempo(): void
    {
        $tagihan = $this->buatTagihanDesember();

        $this->assertSame('Desember 2026', $tagihan->getPeriode()->label());
        $this->assertSame('2026-12-10', $tagihan->getPeriode()->jatuhTempo()->format('Y-m-d'));
        $this->assertSame(StatusTagihan::BelumLunas, $tagihan->getStatus());
    }

    public function test_bayar_sebelum_jatuh_tempo_tidak_kena_denda(): void
    {
        $tagihan = $this->buatTagihanDesember();

        $this->assertSame(0, $tagihan->hitungDenda(new DateTimeImmutable('2026-12-05')));
        $this->assertSame(0, $tagihan->hitungDenda(new DateTimeImmutable('2026-12-10')));
    }

    public function test_telat_tiga_hari_kena_denda_15000(): void
    {
        $tagihan = $this->buatTagihanDesember();

        // jatuh tempo tanggal 10, bayar tanggal 13 = telat 3 hari x 5.000
        $this->assertSame(15000, $tagihan->hitungDenda(new DateTimeImmutable('2026-12-13')));
    }

    public function test_tagihan_lunas_tidak_bisa_dilunasi_lagi(): void
    {
        $tagihan = $this->buatTagihanDesember();
        $tagihan->tandaiLunas();

        try {
            $tagihan->tandaiLunas();
            $this->fail('Seharusnya muncul TagihanSudahLunasException');
        } catch (TagihanSudahLunasException $e) {
            // Exception membawa data: id tagihan dan periodenya
            $this->assertSame('T100', $e->getIdTagihan());
            $this->assertSame('Desember 2026', $e->getData()['periode']);
            $this->assertSame(422, $e->getKodeHttp());
        }
    }

    public function test_bulan_tidak_valid_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Tagihan('T101', 'P001', 'A1', 13, 2026, 800000);
    }
}
