# Sistem Pembayaran Cicilan Tanah

Aplikasi Laravel Fase 1–3 untuk penjualan tanah tunai/cicil: denah kavling, simulasi DP & tenor, pemesanan dengan harga terkunci, unggah dan verifikasi bukti bayar, denda keterlambatan, kwitansi PDF, dashboard dan laporan admin, log aktivitas, tautan WhatsApp, reset kata sandi, kelola pengguna, serta pembatalan pesanan manual dan otomatis.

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

## Tugas terjadwal

Scheduler menjalankan dua perintah tiap dini hari (Asia/Jakarta):

- `app:update-tagihan-terlambat` (01:00) memperbarui denda angsuran yang lewat jatuh tempo.
- `app:batalkan-pesanan-kedaluwarsa` (01:10) membatalkan pesanan yang belum dibayar melewati `batas_bayar_pesanan_hari` (default 3 hari) dan mengembalikan kavling ke status tersedia.

Agar benar-benar berjalan, daftarkan cron pada server:

```cron
* * * * * cd /path/ke/proyek && php artisan schedule:run >> /dev/null 2>&1
```

Cek jadwal dengan `php artisan schedule:list`. Untuk menjalankan sekali secara manual:

```bash
php artisan app:update-tagihan-terlambat
php artisan app:batalkan-pesanan-kedaluwarsa
```

## Laporan dan ekspor

Menu **Laporan** menampilkan total pokok, total denda, total pemasukan, rekap per pembeli, dan rincian pembayaran terverifikasi pada rentang tanggal yang dipilih. Tersedia ekspor **CSV** (bisa dibuka di Excel) dan **PDF**.

## Log aktivitas

Menu **Log Aktivitas** mencatat aksi admin yang menyangkut uang, harga, pesanan, dan pengaturan: verifikasi/penolakan pembayaran, ubah harga kavling, ubah pengaturan, dan pembatalan pesanan otomatis.

## Tautan WhatsApp

Daftar tunggakan di dashboard admin punya tautan `wa.me` berisi pesan tagihan yang siap dikirim ke nomor pembeli. Pembeli juga melihat penanda **Terlambat** atau **Segera jatuh tempo** pada jadwal tagihannya.

## Reset kata sandi

Halaman **Masuk** menyediakan tautan "Lupa kata sandi?". Tautan reset dikirim lewat email sesuai konfigurasi `MAIL_*`. Secara default `.env.example` memakai `MAIL_MAILER=log`, jadi tautan hanya tercatat di `storage/logs/laravel.log`. Untuk pengiriman nyata, isi kredensial SMTP.

Tanpa SMTP, admin tetap bisa mengganti kata sandi pembeli lewat menu **Pengguna** dan menyampaikan sandi baru secara langsung.

## Pembatalan pesanan

Menu **Pesanan** punya kolom **Batalkan**: admin mengisi alasan, pesanan berstatus `dibatalkan`, kavling kembali `tersedia`, dan aksi tercatat di log. Pesanan yang masih punya bukti bayar `menunggu` atau `terverifikasi` tidak dapat dibatalkan lewat menu ini karena belum ada alur refund; selesaikan pembayaran/refund secara manual lebih dulu.

## Pengujian dan formatting

```bash
php artisan test
vendor/bin/pint
```

Tes memakai SQLite `:memory:` dari `phpunit.xml`, jadi tidak mengubah database MySQL. Suite yang sama sudah dijalankan pada MySQL dengan database uji terpisah:

```powershell
$env:DB_CONNECTION='mysql'; $env:DB_DATABASE='web_cicilan_tanah_uji'
php artisan test
```

## Struktur layout & rute

Satu layout utama `resources/views/layouts/app.blade.php` (navigasi otomatis menyesuaikan peran); halaman auth memakai `layouts/auth` terpisah. Tidak ada halaman publik di luar bagian auth; `/` mengarahkan tamu ke login.

Hanya dua area rute:

- `admin.*` di `/admin/*` — wajib role `admin`.
- `pembeli.*` di `/pembeli/*` — wajib role `pembeli`.

`EnsureRole` memblokir silang: admin tidak bisa mengakses area pembeli dan sebaliknya.

## Catatan

- Bukti pembayaran disimpan di `storage/app/private/bukti`; izinkan penulisan direktori `storage/` dan `bootstrap/cache/`.
- Rahasiakan `.env` dan ganti password akun demo sebelum dipakai di lingkungan publik.
- Fase 3 selesai: pengujian SQLite + MySQL, perbaikan pembayaran ganda, kelola pengguna, dan pembatalan manual. Tidak termasuk: pembayaran sebagian, payment gateway, SMTP, dan notifikasi otomatis selain tautan `wa.me` manual.
