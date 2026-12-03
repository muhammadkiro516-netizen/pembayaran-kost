<?php

namespace App\Models;

use App\Enums\StatusTagihan;
use App\Exceptions\TagihanSudahLunasException;
use DateTimeImmutable;

/**
 * Tagihan sewa kost untuk satu penghuni di satu bulan.
 *
 * [SYARAT 2: Komposisi / Composition]
 * Tagihan MEMILIKI sebuah Periode. Objek Periode dibuat di dalam
 * constructor Tagihan ("new Periode(...)"), bukan dikirim dari luar.
 * Artinya Periode adalah bagian dari Tagihan: kalau Tagihan dihapus,
 * Periode-nya ikut hilang. Itulah ciri komposisi.
 */
class Tagihan
{
    /** Denda keterlambatan per hari setelah jatuh tempo. */
    public const DENDA_PER_HARI = 5000;

    private Periode $periode;

    public function __construct(
        private string $id,
        private string $penghuniId,
        private string $nomorKamar,
        int $bulan,
        int $tahun,
        private int $jumlah,
        private StatusTagihan $status = StatusTagihan::BelumLunas,
    ) {
        // Di sinilah komposisi terjadi
        $this->periode = new Periode($bulan, $tahun);
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getPenghuniId(): string
    {
        return $this->penghuniId;
    }

    public function getNomorKamar(): string
    {
        return $this->nomorKamar;
    }

    public function getPeriode(): Periode
    {
        return $this->periode;
    }

    public function getJumlah(): int
    {
        return $this->jumlah;
    }

    public function getStatus(): StatusTagihan
    {
        return $this->status;
    }

    /**
     * Menghitung denda kalau bayarnya lewat tanggal jatuh tempo.
     * Contoh: jatuh tempo 10 Desember, bayar 13 Desember
     * berarti telat 3 hari, dendanya 3 x Rp5.000 = Rp15.000.
     */
    public function hitungDenda(DateTimeImmutable $tanggalBayar): int
    {
        $jatuhTempo = $this->periode->jatuhTempo();

        // Bayar sebelum atau tepat di hari jatuh tempo: tidak kena denda
        if ($tanggalBayar <= $jatuhTempo) {
            return 0;
        }

        $hariTelat = $jatuhTempo->diff($tanggalBayar)->days;

        return $hariTelat * self::DENDA_PER_HARI;
    }

    /**
     * Mengubah status menjadi lunas.
     * Kalau sudah lunas sebelumnya, lempar exception supaya tidak dobel bayar.
     */
    public function tandaiLunas(): void
    {
        if (! $this->status->bisaDibayar()) {
            throw new TagihanSudahLunasException($this->id, $this->periode->label());
        }

        $this->status = StatusTagihan::Lunas;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'penghuni_id' => $this->penghuniId,
            'nomor_kamar' => $this->nomorKamar,
            'bulan' => $this->periode->getBulan(),
            'tahun' => $this->periode->getTahun(),
            'periode' => $this->periode->label(),
            'jatuh_tempo' => $this->periode->jatuhTempo()->format('Y-m-d'),
            'jumlah' => $this->jumlah,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
        ];
    }
}
