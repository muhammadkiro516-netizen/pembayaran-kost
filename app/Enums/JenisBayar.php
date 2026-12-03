<?php

namespace App\Enums;

use App\CaraBayar\BayarEwallet;
use App\CaraBayar\BayarTransfer;
use App\CaraBayar\BayarTunai;
use App\Interfaces\CaraBayar;

/**
 * [SYARAT 4: Enum yang punya perilaku] (enum kedua)
 *
 * Pilihan cara bayar yang diterima kost: tunai, transfer bank, atau e-wallet.
 *
 * Perilakunya: buatCaraBayar() mengubah pilihan dari user (teks "tunai")
 * menjadi objek yang bisa menghitung biaya admin (objek BayarTunai).
 */
enum JenisBayar: string
{
    case Tunai = 'tunai';
    case Transfer = 'transfer';
    case Ewallet = 'ewallet';

    /**
     * Membuat objek cara bayar sesuai pilihan.
     * Hasilnya selalu bertipe interface CaraBayar, jadi service
     * tidak perlu tahu kelas aslinya yang mana.
     */
    public function buatCaraBayar(): CaraBayar
    {
        return match ($this) {
            self::Tunai => new BayarTunai(),
            self::Transfer => new BayarTransfer(),
            self::Ewallet => new BayarEwallet(),
        };
    }
}
