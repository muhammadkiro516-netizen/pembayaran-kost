<?php

namespace Tests\Feature;

use App\Repositories\KamarRepository;
use App\Repositories\PembayaranRepository;
use App\Repositories\PenghuniRepository;
use App\Repositories\TagihanRepository;
use Tests\TestCase;

/**
 * Feature test: menguji endpoint API dari luar, seperti memakai Postman.
 * (Ini tambahan di luar 8 unit test wajib.)
 */
class ApiTest extends TestCase
{
    private string $folderSementara;

    protected function setUp(): void
    {
        parent::setUp();

        // Ganti semua repository supaya memakai folder sementara.
        // Jadi data di storage/app/data tidak ikut berubah saat testing.
        $this->folderSementara = sys_get_temp_dir() . '/kost-api-test-' . uniqid();
        $this->app->instance(KamarRepository::class, new KamarRepository($this->folderSementara));
        $this->app->instance(PenghuniRepository::class, new PenghuniRepository($this->folderSementara));
        $this->app->instance(TagihanRepository::class, new TagihanRepository($this->folderSementara));
        $this->app->instance(PembayaranRepository::class, new PembayaranRepository($this->folderSementara));
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->folderSementara . '/*.json') ?: []);
        @rmdir($this->folderSementara);

        parent::tearDown();
    }

    public function test_daftar_kamar_berbentuk_json(): void
    {
        $this->getJson('/api/kamar')
            ->assertOk()
            ->assertJsonPath('sukses', true)
            ->assertJsonCount(7, 'data')
            ->assertJsonPath('data.4.harga_per_bulan', 1250000);
    }

    public function test_tagihan_yang_tidak_ada_dibalas_404(): void
    {
        $this->getJson('/api/tagihan/T999')
            ->assertNotFound()
            ->assertJsonPath('sukses', false)
            ->assertJsonPath('data.id_dicari', 'T999');
    }

    public function test_alur_bayar_tagihan_lewat_api(): void
    {
        $this->postJson('/api/tagihan/T006/bayar', [
            'jenis_bayar' => 'ewallet',
            'uang_diterima' => 900000,
            'tanggal_bayar' => '2026-12-09',
        ])
            ->assertCreated()
            ->assertJsonPath('data.biaya_admin', 8500)
            ->assertJsonPath('data.total_bayar', 858500);

        $this->getJson('/api/tagihan/T006')->assertJsonPath('data.status', 'lunas');

        // Bayar lagi tagihan yang sama: harus ditolak
        $this->postJson('/api/tagihan/T006/bayar', [
            'jenis_bayar' => 'tunai',
            'uang_diterima' => 900000,
        ])->assertStatus(422);
    }

    public function test_input_salah_ditolak_oleh_validasi(): void
    {
        $this->postJson('/api/tagihan/T004/bayar', ['jenis_bayar' => 'kartu_kredit'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['jenis_bayar', 'uang_diterima']);
    }
}
