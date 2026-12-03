<?php

namespace App\Models;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Periode = bulan dan tahun sebuah tagihan, misalnya Desember 2026.
 *
 * Kelas ini adalah "bagian" dari Tagihan (lihat SYARAT 2: Komposisi
 * di kelas Tagihan). Periode tidak berdiri sendiri; dia dibuat
 * oleh Tagihan dan ikut hilang kalau Tagihan-nya hilang.
 */
class Periode
{
    /** Batas bayar setiap bulan adalah tanggal 10. */
    public const TANGGAL_JATUH_TEMPO = 10;

    private const NAMA_BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public function __construct(
        private int $bulan,
        private int $tahun,
    ) {
        // Cegah bulan yang tidak masuk akal, misalnya bulan 13
        if ($bulan < 1 || $bulan > 12) {
            throw new InvalidArgumentException("Bulan harus 1 sampai 12, bukan {$bulan}");
        }
    }

    public function getBulan(): int
    {
        return $this->bulan;
    }

    public function getTahun(): int
    {
        return $this->tahun;
    }

    /** Contoh hasil: "Desember 2026" */
    public function label(): string
    {
        return self::NAMA_BULAN[$this->bulan] . ' ' . $this->tahun;
    }

    /** Tanggal terakhir boleh bayar tanpa denda. Contoh: 2026-12-10 */
    public function jatuhTempo(): DateTimeImmutable
    {
        return new DateTimeImmutable(
            sprintf('%04d-%02d-%02d', $this->tahun, $this->bulan, self::TANGGAL_JATUH_TEMPO)
        );
    }
}
