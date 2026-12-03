<?php

namespace Tests\Unit;

use App\CaraBayar\BayarEwallet;
use App\CaraBayar\BayarTransfer;
use App\CaraBayar\BayarTunai;
use App\Enums\JenisBayar;
use App\Enums\StatusTagihan;
use PHPUnit\Framework\TestCase;

/**
 * Menguji perilaku (method) di dalam enum.
 */
class EnumTest extends TestCase
{
    public function test_hanya_tagihan_belum_lunas_yang_bisa_dibayar(): void
    {
        $this->assertTrue(StatusTagihan::BelumLunas->bisaDibayar());
        $this->assertFalse(StatusTagihan::Lunas->bisaDibayar());
        $this->assertSame('Belum Lunas', StatusTagihan::BelumLunas->label());
    }

    public function test_jenis_bayar_membuat_objek_cara_bayar_yang_tepat(): void
    {
        $this->assertInstanceOf(BayarTunai::class, JenisBayar::Tunai->buatCaraBayar());
        $this->assertInstanceOf(BayarTransfer::class, JenisBayar::Transfer->buatCaraBayar());
        $this->assertInstanceOf(BayarEwallet::class, JenisBayar::Ewallet->buatCaraBayar());
    }
}
