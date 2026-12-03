<?php

namespace App\Enums;

/**
 * [SYARAT 4: Enum yang punya perilaku]
 *
 * Enum = kumpulan nilai yang sudah pasti. Status tagihan cuma ada dua:
 * belum lunas atau lunas. Tidak mungkin ada status lain.
 *
 * Enum ini bukan sekadar nilai, karena punya method (perilaku):
 * label() dan bisaDibayar().
 */
enum StatusTagihan: string
{
    case BelumLunas = 'belum_lunas';
    case Lunas = 'lunas';

    /**
     * Teks yang enak dibaca manusia, dipakai di respons JSON.
     */
    public function label(): string
    {
        return match ($this) {
            self::BelumLunas => 'Belum Lunas',
            self::Lunas => 'Lunas',
        };
    }

    /**
     * Aturan bisnis: tagihan hanya boleh dibayar kalau statusnya belum lunas.
     * Jadi kalau sudah lunas, jangan sampai dibayar dua kali.
     */
    public function bisaDibayar(): bool
    {
        return $this === self::BelumLunas;
    }
}
