<?php

namespace Tests\Unit;

use App\Models\KamarStandar;
use App\Models\KamarVip;
use PHPUnit\Framework\TestCase;

/**
 * Menguji pewarisan: KamarStandar dan KamarVip sama-sama anak dari Kamar,
 * tapi cara menghitung harganya berbeda.
 */
class KamarTest extends TestCase
{
    public function test_harga_kamar_standar_sama_dengan_harga_dasar(): void
    {
        $kamar = new KamarStandar('A1', 1, 800000);

        $this->assertSame(800000, $kamar->hargaPerBulan());
        $this->assertSame('standar', $kamar->tipe());
    }

    public function test_harga_kamar_vip_ditambah_biaya_ac(): void
    {
        $kamar = new KamarVip('B1', 2, 1100000);

        // 1.100.000 + 150.000 (AC) = 1.250.000
        $this->assertSame(1250000, $kamar->hargaPerBulan());
        $this->assertContains('AC', $kamar->fasilitas());
    }
}
