<?php

namespace Tests\Unit;

use App\CaraBayar\BayarEwallet;
use App\CaraBayar\BayarTransfer;
use App\CaraBayar\BayarTunai;
use PHPUnit\Framework\TestCase;

/**
 * Menguji tiga kelas yang memakai interface CaraBayar.
 * Method-nya sama (hitungBiayaAdmin), hasilnya berbeda.
 */
class CaraBayarTest extends TestCase
{
    public function test_bayar_tunai_tanpa_biaya_admin(): void
    {
        $this->assertSame(0, (new BayarTunai())->hitungBiayaAdmin(800000));
    }

    public function test_bayar_transfer_biaya_admin_tetap_2500(): void
    {
        $transfer = new BayarTransfer();

        $this->assertSame(2500, $transfer->hitungBiayaAdmin(800000));
        $this->assertSame(2500, $transfer->hitungBiayaAdmin(1250000));
    }

    public function test_bayar_ewallet_satu_persen_dengan_minimal_1000(): void
    {
        $ewallet = new BayarEwallet();

        // 1% dari 1.250.000 = 12.500
        $this->assertSame(12500, $ewallet->hitungBiayaAdmin(1250000));
        // 1% dari 50.000 = 500, tapi minimal 1.000
        $this->assertSame(1000, $ewallet->hitungBiayaAdmin(50000));
    }
}
