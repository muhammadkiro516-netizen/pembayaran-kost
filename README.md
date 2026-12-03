# API Sistem Manajemen Pembayaran Kost

Tugas Besar Praktikum PBO A, Ruang 320 (R. AI), Kelompok 10.

| NPM | Nama | Peran |
| --- | --- | --- |
| 4525210141 | Muhammad Salman Al Farisi | Data kamar & penghuni, repository, tagihan service, README |
| 4525210088 | Vika Elda Lestari | Tagihan & pembayaran, enum, interface, exception, diagram, PPT |

Asisten praktikum: Naufal

## Studi kasus

Pemilik "Kost Melati" (kost fiktif buatan kami) punya 7 kamar dan 5 penghuni. Setiap bulan dia harus membuat tagihan sewa, mencatat siapa yang sudah bayar, dan menghitung denda kalau ada yang telat. Selama ini semuanya dicatat manual di buku, sehingga sering salah hitung.

API ini membantu pemilik kost untuk:

- melihat daftar kamar beserta harga per bulannya (kamar standar dan kamar VIP)
- melihat daftar penghuni
- membuat tagihan bulanan, dengan jumlah yang otomatis diambil dari harga kamar
- membayar tagihan lewat tunai, transfer bank, atau e-wallet, lengkap dengan perhitungan denda dan biaya admin
- melihat riwayat pembayaran

Proyek ini **API murni**: tanpa tampilan web dan tanpa JavaScript. Semua balasan berupa JSON.

## Aturan bisnis

| Aturan | Nilai |
| --- | --- |
| Harga kamar standar | sama dengan harga dasar |
| Harga kamar VIP | harga dasar + Rp150.000 (biaya AC) |
| Jatuh tempo | tanggal 10 setiap bulan |
| Denda telat | Rp5.000 per hari setelah tanggal 10 |
| Admin tunai | Rp0 |
| Admin transfer bank | Rp2.500 |
| Admin e-wallet | 1% dari (tagihan + denda), minimal Rp1.000 |
| Tagihan ganda | satu penghuni hanya boleh punya satu tagihan per bulan |

Contoh: tagihan Rp800.000 dibayar lewat transfer tanggal 13 Desember. Telat 3 hari, jadi dendanya Rp15.000; ditambah admin Rp2.500, totalnya Rp817.500.

## Teknologi

- PHP 8.4 (minimal 8.3)
- Laravel 13
- PHPUnit 12 untuk unit test
- Penyimpanan data: file JSON, **tanpa database**. Jadi tidak perlu setting MySQL sama sekali.

## Cara instalasi

```bash
git clone <link-repository-ini> pembayaran-kost
cd pembayaran-kost
composer install
cp .env.example .env          # di Windows CMD: copy .env.example .env
php artisan key:generate
php artisan serve
```

Lalu buka `http://localhost:8000` di browser atau Postman. Halaman depan menampilkan daftar endpoint.

Untuk mengembalikan data ke kondisi awal (misalnya sebelum demo):

```bash
php artisan kost:reset
```

## Menjalankan unit test

```bash
php artisan test
```

Hasil yang diharapkan: **22 test lulus** (18 unit test di `tests/Unit` dan 4 feature test di `tests/Feature`). Test memakai folder sementara, jadi data asli tidak ikut berubah.

## Daftar endpoint

Semua alamat diawali `http://localhost:8000`.

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/kamar` | Daftar semua kamar |
| GET | `/api/kamar/{nomor}` | Detail satu kamar, contoh `/api/kamar/B1` |
| GET | `/api/penghuni` | Daftar semua penghuni |
| GET | `/api/penghuni/{id}` | Detail satu penghuni, contoh `/api/penghuni/P001` |
| GET | `/api/tagihan` | Daftar semua tagihan |
| GET | `/api/tagihan?status=belum_lunas` | Tagihan yang belum dibayar (bisa juga `lunas`) |
| GET | `/api/tagihan/{id}` | Detail satu tagihan |
| POST | `/api/tagihan` | Membuat tagihan bulanan baru |
| POST | `/api/tagihan/{id}/bayar` | Membayar tagihan |
| GET | `/api/pembayaran` | Riwayat pembayaran |

File `docs/postman-collection.json` bisa di-import ke Postman supaya tidak perlu mengetik request satu per satu.

### Contoh: membuat tagihan

`POST /api/tagihan`

```json
{ "penghuni_id": "P005", "bulan": 12, "tahun": 2026 }
```

Balasan (201):

```json
{
  "sukses": true,
  "pesan": "Tagihan baru berhasil dibuat",
  "data": {
    "id": "T008", "penghuni_id": "P005", "nomor_kamar": "B3",
    "bulan": 12, "tahun": 2026, "periode": "Desember 2026",
    "jatuh_tempo": "2026-12-10", "jumlah": 1350000,
    "status": "belum_lunas", "status_label": "Belum Lunas"
  }
}
```

### Contoh: membayar tagihan

`POST /api/tagihan/T005/bayar`

```json
{ "jenis_bayar": "tunai", "uang_diterima": 850000, "tanggal_bayar": "2026-12-14" }
```

`jenis_bayar` diisi `tunai`, `transfer`, atau `ewallet`. `tanggal_bayar` boleh dikosongkan, nanti otomatis memakai tanggal hari ini.

Balasan (201):

```json
{
  "sukses": true,
  "pesan": "Pembayaran berhasil, tagihan sudah lunas",
  "data": {
    "id": "BYR004", "tagihan_id": "T005", "jenis_bayar": "tunai",
    "jumlah_tagihan": 800000, "denda": 20000, "biaya_admin": 0,
    "total_bayar": 820000, "uang_diterima": 850000, "kembalian": 30000,
    "tanggal_bayar": "2026-12-14"
  }
}
```

### Contoh balasan error

Uang kurang (422):

```json
{
  "sukses": false,
  "pesan": "Uang yang dibayarkan kurang Rp320.000",
  "data": { "total_harus_bayar": 820000, "uang_diterima": 500000, "kekurangan": 320000 }
}
```

| Kondisi | Exception | Kode HTTP |
| --- | --- | --- |
| Id kamar / penghuni / tagihan tidak ada | `DataTidakDitemukanException` | 404 |
| Tagihan sudah lunas tapi dibayar lagi | `TagihanSudahLunasException` | 422 |
| Tagihan bulan yang sama dibuat dua kali | `TagihanSudahAdaException` | 422 |
| Uang kurang dari total | `UangKurangException` | 422 |
| Input kosong atau salah format | validasi Laravel | 422 |

## Struktur folder

Hanya folder yang kami ubah atau tambahkan:

```
app/
├── CaraBayar/          BayarTunai, BayarTransfer, BayarEwallet
├── Enums/              StatusTagihan, JenisBayar
├── Exceptions/         KostException + 4 exception turunannya
├── Http/Controllers/   Kamar, Penghuni, Tagihan, Pembayaran
├── Interfaces/         CaraBayar, RepositoryInterface
├── Models/             Kamar, KamarStandar, KamarVip, Penghuni, Tagihan, Periode, Pembayaran
├── Repositories/       JsonRepository + 4 repository
└── Services/           TagihanService, PembayaranService
database/data/          data dummy awal (JSON buatan kami sendiri)
docs/                   class diagram, sequence diagram, koleksi Postman
routes/api.php          daftar endpoint
tests/Unit/             18 unit test
tests/Feature/          4 test endpoint
```

Catatan: kelas di `app/Models` adalah kelas PHP biasa, bukan Eloquent, karena datanya disimpan di file JSON.

Alur sebuah request: **Route → Controller → Service → Repository → file JSON**. Controller hanya menerima dan membalas, Service berisi aturan bisnis, dan Repository hanya mengurus baca-tulis data.

## Peta syarat tugas

| No | Syarat | Di mana |
| --- | --- | --- |
| 1 | Minimal 8 class | 31 file buatan kami: 27 class, 2 interface, 2 enum (lihat struktur folder) |
| 2 | Pewarisan | `Kamar` → `KamarStandar`, `KamarVip` (juga `JsonRepository` → 4 repository, `KostException` → 4 exception) |
| 2 | Komposisi | `Tagihan` membuat dan memiliki `Periode` di constructor-nya |
| 3 | Interface oleh ≥ 2 class | `CaraBayar` dipakai `BayarTunai`, `BayarTransfer`, `BayarEwallet` |
| 4 | Enum berperilaku | `StatusTagihan` (`label()`, `bisaDibayar()`), `JenisBayar` (`buatCaraBayar()`) |
| 5 | ≥ 3 custom exception yang membawa data | `DataTidakDitemukanException`, `TagihanSudahLunasException`, `TagihanSudahAdaException`, `UangKurangException` |
| 6 | Repository Pattern + DI constructor | `app/Repositories`, dipakai lewat constructor di `TagihanService`, `PembayaranService`, dan controller |
| 7 | ≥ 8 unit test lulus | 18 unit test di `tests/Unit` (+ 4 feature test) |
| 8 | Class diagram & sequence diagram PlantUML | `docs/class-diagram.puml`, `docs/sequence-bayar-tagihan.puml`, `docs/sequence-buat-tagihan.puml` |

## Melihat diagram

File `.puml` di folder `docs` bisa dibuka dengan dua cara:

1. Buka https://www.plantuml.com/plantuml, tempel isi file, lalu simpan gambarnya sebagai PNG.
2. Di VS Code, pasang extension **PlantUML** (jebbs), buka file `.puml`, tekan `Alt + D`.

## Data dummy

Semua data dibuat sendiri oleh kelompok, tidak diambil dari internet. Isinya ada di `database/data`:

- `kamar.json`: 7 kamar (A1 sampai A4 standar di lantai 1, B1 sampai B3 VIP di lantai 2)
- `penghuni.json`: 5 penghuni
- `tagihan.json`: 7 tagihan (November 2026 sudah lunas, Desember 2026 sebagian besar belum)
- `pembayaran.json`: 3 riwayat pembayaran

Saat aplikasi jalan, data disalin ke `storage/app/data` dan perubahan disimpan di sana. File di `database/data` tidak pernah berubah.
