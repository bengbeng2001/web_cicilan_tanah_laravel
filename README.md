# Sistem Pembayaran Cicilan Tanah

Aplikasi Laravel Fase 1 untuk penjualan tanah tunai/cicil: denah kavling, simulasi DP & tenor, pemesanan dengan harga terkunci, unggah dan verifikasi bukti bayar, denda keterlambatan, kwitansi PDF, serta dashboard admin.

## Kebutuhan

- PHP 8.4 dengan ekstensi `pdo_mysql`, `mbstring`, `dom`, `gd`
- Composer
- Node.js + npm
- MySQL (Laragon: user `root`, password kosong)

## Cara menjalankan

### 1. Siapkan database

Buat database `web_cicilan_tanah` di phpMyAdmin/Laragon, atau lewat CLI:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS web_cicilan_tanah;"
```

### 2. Install dependensi dan environment

```bash
composer install
cp .env.example .env
php artisan key:generate
```

`.env.example` sudah memakai MySQL Laragon (`DB_HOST=127.0.0.1`, `DB_DATABASE=web_cicilan_tanah`, `DB_USERNAME=root`, `DB_PASSWORD=`). Sesuaikan bila konfigurasi MySQL Anda berbeda.

### 3. Migrasi + data awal

```bash
php artisan migrate:fresh --seed
```

Seeder membuat 2 akun demo, 12 kavling, 12 opsi DP/tenor, dan pengaturan denda/rekening.

### 4. Build aset frontend

```bash
npm install
npm run build
```

### 5. Jalankan aplikasi

Cara tercepat (server + Vite + queue + log sekaligus):

```bash
composer run dev
```

Atau dua terminal terpisah:

```bash
php artisan serve
npm run dev
```

Buka `http://localhost:8000`.

Jika hanya membuka hasil build (`npm run build`), cukup `php artisan serve`.

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@tanah.test` | `password` |
| Pembeli | `pembeli@tanah.test` | `password` |

## Alur singkat

1. Pembeli daftar/masuk, buka denah, pilih kavling.
2. Pilih **Pesan Tunai** atau simulasi DP (10/20/30/50%) + tenor (12/24/36 bulan), lalu **Konfirmasi Cicilan**.
3. Harga terkunci dan kavling tidak bisa dipesan dua kali.
4. Pembeli transfer ke rekening di halaman tagihan, lalu unggah bukti (JPG/PNG/PDF, maks. 2 MB).
5. Admin memverifikasi atau menolak disertai alasan; bukti yang ditolak bisa diunggah ulang.
6. Setelah terverifikasi, pembeli dapat mengunduh kwitansi PDF (`KW-0001`, `KW-0002`, ...).

Aturan denda: 0,1% per minggu dari pokok, maksimal 5%, tanpa masa tenggang. Denda dihitung saat unggah bukti dan dikunci setelah itu.

## Denda otomatis

Scheduler `app:update-tagihan-terlambat` berjalan tiap 01:00 Asia/Jakarta. Agar benar-benar berjalan, daftarkan cron pada server:

```cron
* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1
```

Cek jadwal dengan `php artisan schedule:list`. Untuk menjalankan sekali secara manual:

```bash
php artisan app:update-tagihan-terlambat
```

## Pengujian dan formatting

```bash
php artisan test
vendor/bin/pint
```

Tes memakai SQLite `:memory:` dari `phpunit.xml`, jadi tidak mengubah database MySQL.

## Catatan

- Bukti pembayaran disimpan di `storage/app/private/bukti`; izinkan penulisan direktori `storage/` dan `bootstrap/cache/`.
- Rahasiakan `.env` dan ganti password akun demo sebelum dipakai di lingkungan publik.
- Fase 2 (belum termasuk): laporan/ekspor, reset password, notifikasi WhatsApp, log lengkap, dan pembatalan otomatis pesanan.
