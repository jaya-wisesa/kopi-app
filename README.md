# ☕ Kopi Nusantara — Aplikasi Penjualan Kopi (Laravel 12)

Project UAS Pemrograman Web 2.

## Fitur (sesuai ketentuan)

| Ketentuan | Implementasi |
|---|---|
| 1. Autentikasi | Login username/email + password, role **admin** & **kasir**, logout, halaman login background kopi + animasi "Login Berhasil" |
| 2. CRUD min. 2 tabel berelasi | Jenis Kopi → Data Kopi (price list & stok) → Stok Masuk, Kasir (users) → Transaksi Penjualan → Detail Penjualan |
| 3. Cetak/simpan PDF | Struk transaksi (PDF), Laporan penjualan (PDF) + export Excel |

Menu:
- **Dashboard** – omzet hari ini/bulan ini, grafik 7 hari, kopi terlaris, stok menipis
- **Jenis Kopi** (admin) – CRUD
- **Data Kopi & Harga** (admin) – CRUD produk kopi + price list
- **Stok Kopi** (admin) – posisi stok + input stok masuk (riwayat)
- **Data Kasir** (admin) – CRUD user kasir/admin
- **Penjualan Baru** – pilih kopi, harga otomatis dari price list, cek stok, hitung grand total & kembalian
- **Data Penjualan** – list transaksi (no transaksi, tanggal create, kasir, grand total), detail, cetak struk PDF, batal transaksi (admin)
- **Laporan Penjualan** – filter tanggal & kasir, export **Excel** dan **PDF**

## Relasi Tabel (ERD singkat)

```
jenis_kopi 1 ──< kopi 1 ──< stok_masuk >── 1 users
                   │
                   └──< penjualan_detail >── 1 penjualan >── 1 users (kasir)
```

- `jenis_kopi` (id, kode, nama, deskripsi)
- `kopi` (id, jenis_kopi_id, kode, nama, satuan, harga, stok, stok_minimum, keterangan)
- `stok_masuk` (id, kopi_id, user_id, tanggal, qty, keterangan)
- `users` (id, name, username, email, no_hp, role, is_active, password)
- `penjualan` (id, no_transaksi, tanggal, user_id, nama_pelanggan, total_item, grand_total, bayar, kembali, catatan, created_at)
- `penjualan_detail` (id, penjualan_id, kopi_id, qty, harga, subtotal)

## Cara Install (XAMPP / Laragon)

Syarat: PHP 8.2 – 8.5, Composer, MySQL. Aktifkan ekstensi PHP `gd`, `zip`, `mbstring`, `xml`, `intl` (di `C:\xampp\php\php.ini` hapus tanda `;` di depan `extension=gd`, `extension=zip`, `extension=intl`, lalu restart Apache).

```bash
cd kopi-app
composer install
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate
```

Buat database `db_penjualan_kopi` di phpMyAdmin, cek isi `.env` (DB_USERNAME/DB_PASSWORD), lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Login (dari seeder)

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Kasir | `kasir` | `kasir123` |
| Kasir | `budi` | `kasir123` |

## Catatan

- Tampilan pakai Bootstrap 5 via CDN, jadi butuh koneksi internet saat dibuka.
- Background login: foto kopi online, cadangannya ilustrasi `public/images/coffee-bg.svg` kalau offline. Mau ganti foto sendiri? Taruh gambar di `public/images/` lalu ubah URL di `resources/views/auth/login.blade.php`.
- Harga di transaksi selalu diambil dari master kopi (price list) di server, bukan dari input form, dan stok otomatis berkurang saat transaksi disimpan.
- Reset data: `php artisan migrate:fresh --seed`

## Struktur File Penting

```
app/Http/Controllers/   AuthController, DashboardController, JenisKopiController, KopiController,
                        StokController, KasirController, PenjualanController, LaporanController
app/Models/             User, JenisKopi, Kopi, StokMasuk, Penjualan, PenjualanDetail
app/Exports/            LaporanPenjualanExport (Excel, pakai PhpSpreadsheet)
app/Http/Middleware/    RoleMiddleware
database/migrations/    struktur tabel
database/seeders/       data contoh
resources/views/        tampilan Blade
routes/web.php          routing
```
