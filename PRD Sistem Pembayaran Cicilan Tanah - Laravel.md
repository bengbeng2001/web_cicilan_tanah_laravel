# PRD Sistem Pembayaran Cicilan Tanah

Versi 1.0 | 15 Oktober 2026 | Status: Fix

## 1. Ringkasan

Website untuk menjual kavling tanah dengan dua cara bayar: cash atau cicil. Pembeli memesan kavling, memilih cara bayar, membayar lewat transfer manual, lalu mengunggah bukti. Admin memverifikasi bukti, dan sistem menerbitkan kwitansi. Untuk cicilan, sistem membuat jadwal angsuran otomatis dan menghitung denda keterlambatan.

Tujuan:

- Pemesanan, pembayaran, dan cicilan tercatat di satu sistem.
- Pembeli bisa melihat sisa tagihan, jadwal, dan riwayat bayar kapan saja.
- Admin memantau pembayaran dan tunggakan tanpa menghitung manual.
- Kwitansi dan denda dihitung otomatis dengan aturan yang sama untuk semua pembeli.

Referensi tampilan dan alur: prototype di https://claude.ai/artifact/3G9ddZPvAVNwBYRytFnfXV

## 2. Pengguna

| Peran | Deskripsi | Hak utama |
| --- | --- | --- |
| Pembeli | Calon atau pemilik tanah | Melihat denah, memesan, membayar, mengunggah bukti, mengunduh kwitansi |
| Admin | Staf penjual tanah | Kelola kavling, verifikasi pembayaran, pantau tunggakan, atur denda, lihat laporan |
| Pemilik (opsional) | Pemilik usaha | Hanya melihat dashboard dan laporan |

## 3. Ruang lingkup

Di dalam cakupan:

- Denah dan data kavling (blok, luas m², harga, status)
- Pemesanan dengan pilihan Cash atau Cicil, termasuk pilihan DP dan tenor
- Pembayaran manual dengan unggah bukti transfer dan verifikasi admin
- Jadwal angsuran otomatis dan denda keterlambatan
- Kwitansi PDF
- Dashboard dan laporan admin

Di luar cakupan (versi 1):

- Payment gateway, virtual account, dan QRIS
- Notifikasi WhatsApp atau SMS otomatis (hanya tautan wa.me manual)
- Perjanjian jual beli (PPJB), tanda tangan digital, dan proses sertifikat atau balik nama
- Peta GIS sungguhan (denah hanya berupa tampilan blok)
- Pembayaran sebagian, pelunasan dipercepat, dan pengembalian dana otomatis

## 4. Alur utama

**A. Pembelian cash**

1. Pembeli memilih kavling tersedia lalu menekan Pesan.
2. Pembeli memilih Cash. Sistem membuat pesanan, kavling berstatus dipesan.
3. Pembeli transfer ke rekening yang ditampilkan, lalu mengunggah bukti.
4. Admin memverifikasi. Pesanan lunas, kavling terjual.
5. Sistem menerbitkan kwitansi berisi data pembeli, kavling, luas m², dan harga.

**B. Pembelian cicil**

1. Pembeli memilih kavling lalu memilih Cicil.
2. Pembeli memilih DP dan tenor. Sistem menampilkan simulasi: DP, sisa tagihan, angsuran per bulan, dan jadwal.
3. Pembeli mengonfirmasi. Sistem membuat tagihan DP dan seluruh angsuran.
4. Pembeli membayar DP dan mengunggah bukti. Setelah diverifikasi, kavling terjual.
5. Setiap bulan pembeli membayar angsuran dan mengunggah bukti. Admin memverifikasi, kwitansi terbit per pembayaran.
6. Setelah seluruh tagihan lunas, pesanan berstatus lunas.

**C. Keterlambatan**

1. Angsuran yang lewat jatuh tempo ditandai terlambat oleh sistem setiap hari.
2. Denda dihitung sesuai aturan bisnis dan ditambahkan ke total tagihan.
3. Admin melihat daftar tunggakan dan dapat menghubungi pembeli.

## 5. Kebutuhan fungsional

Prioritas: Must = wajib versi 1, Should = diutamakan jika waktu cukup.

**Akun dan akses**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-01 | Pembeli registrasi dan login (nama, email, no. HP, password) | Must |
| FR-02 | Admin login; akun admin dibuat oleh seeder atau admin lain | Must |
| FR-03 | Akses dibatasi per peran; pembeli hanya melihat data miliknya | Must |
| FR-04 | Reset password lewat email | Should |

**Kavling**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-05 | Admin menambah, mengubah, dan menonaktifkan kavling (kode, blok, nomor, luas m², harga, keterangan) | Must |
| FR-06 | Status kavling tersedia, dipesan, terjual berubah otomatis mengikuti pemesanan dan pembayaran | Must |
| FR-07 | Pembeli melihat denah kavling berwarna sesuai status, beserta luas dan harga | Must |
| FR-08 | Admin mengatur opsi DP dan tenor; default berlaku untuk semua kavling, bisa dikhususkan per kavling | Must |

**Pemesanan**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-09 | Pembeli memesan kavling berstatus tersedia, lalu memilih Cash atau Cicil | Must |
| FR-10 | Untuk Cicil, pembeli memilih DP dan tenor dari opsi aktif; sistem menampilkan simulasi sebelum konfirmasi | Must |
| FR-11 | Harga, DP, dan angsuran dikunci saat pesanan dikonfirmasi; perubahan harga kemudian tidak mengubah pesanan lama | Must |
| FR-12 | Satu kavling hanya bisa dipesan satu pembeli pada satu waktu (cegah pesanan ganda) | Must |
| FR-13 | Pesanan yang tidak dibayar melewati batas waktu otomatis dibatalkan dan kavling kembali tersedia | Should |
| FR-14 | Admin dapat membatalkan pesanan dengan alasan | Should |

**Pembayaran dan verifikasi**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-15 | Halaman pembayaran menampilkan rekening tujuan dan total tagihan (pokok + denda) | Must |
| FR-16 | Pembeli mengunggah bukti transfer (JPG, PNG, PDF, maksimal 2 MB) | Must |
| FR-17 | Admin melihat antrean bukti, lalu memverifikasi atau menolak dengan alasan | Must |
| FR-18 | Pembeli melihat status tagihan (belum bayar, menunggu verifikasi, lunas, ditolak) dan dapat mengunggah ulang bila ditolak | Must |
| FR-19 | Cash terverifikasi: pesanan lunas, kavling terjual | Must |
| FR-20 | Cicil: DP terverifikasi membuat kavling terjual; seluruh tagihan lunas membuat pesanan lunas | Must |

**Kwitansi**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-21 | Kwitansi PDF terbit otomatis setelah verifikasi dengan nomor unik berurutan (KW-0001, dst.) | Must |
| FR-22 | Isi kwitansi: tanggal, nama pembeli, untuk pembayaran apa, kavling, luas m², harga tanah, harga per m², pokok, denda, total | Must |
| FR-23 | Pembeli dan admin dapat mengunduh ulang kwitansi | Must |

**Denda dan pengingat**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-24 | Sistem menghitung denda angsuran yang lewat jatuh tempo sesuai aturan bisnis | Must |
| FR-25 | Status terlambat dan denda diperbarui otomatis setiap hari (scheduler) | Must |
| FR-26 | Admin mengatur persentase denda, batas maksimal, dan masa tenggang | Must |
| FR-27 | Denda terkunci pada nilai saat bukti bayar diunggah; kwitansi mencantumkan rinciannya | Must |
| FR-28 | Dashboard pembeli menandai tagihan yang mendekati dan melewati jatuh tempo | Should |
| FR-29 | Admin membuka daftar tunggakan dan menghubungi pembeli lewat tautan wa.me berisi pesan tagihan | Should |

**Laporan dan pengawasan**

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-30 | Dashboard admin: kavling tersedia, bukti menunggu verifikasi, angsuran terlambat, total denda berjalan | Must |
| FR-31 | Laporan pemasukan per periode dan rekap per pembeli | Should |
| FR-32 | Ekspor laporan ke Excel dan PDF | Should |
| FR-33 | Log aktivitas admin (verifikasi, ubah harga, ubah pengaturan) | Should |

## 6. Aturan bisnis

- **Angsuran per bulan** = (harga − DP) ÷ tenor. Dibulatkan ke rupiah terdekat; selisih pembulatan masuk ke angsuran terakhir.
- **DP** = persen DP × harga. Opsi awal: DP 10, 20, 30, 50 persen dan tenor 12, 24, 36 bulan. Admin dapat mengubahnya.
- **Tanpa bunga**: harga cicil sama dengan harga cash, kecuali ada keputusan lain (lihat bagian 12).
- **Jatuh tempo**: tagihan DP atau cash jatuh tempo pada hari pesanan dikonfirmasi. Angsuran ke-n jatuh tempo n bulan setelah tanggal konfirmasi, pada tanggal yang sama (akhir bulan bila tanggalnya tidak ada).
- **Denda** hanya untuk angsuran (bukan DP atau cash):
  - denda = nominal angsuran × 0,1% × jumlah minggu terlambat
  - jumlah minggu = pembulatan ke atas dari (hari terlambat ÷ 7)
  - tidak berbunga: denda tidak dihitung dari denda sebelumnya
  - batas maksimal denda 5% dari nominal angsuran, masa tenggang 0 hari (nilai awal, bisa diubah admin)
  - hari terlambat dihitung sampai tanggal pembeli mengunggah bukti bayar
- **Contoh**: angsuran Rp 9.000.000 terlambat 10 hari = 2 minggu, denda Rp 18.000, total tagihan Rp 9.018.000.
- Satu bukti bayar untuk satu tagihan. Pembayaran sebagian belum didukung.
- **Status kavling**: tersedia, dipesan (sudah ada pesanan, belum terverifikasi), terjual (cash atau DP terverifikasi).
- **Status pesanan**: menunggu pembayaran, aktif (cicilan berjalan), lunas, dibatalkan.
- **Status tagihan**: belum bayar, menunggu verifikasi, lunas. Terlambat adalah status turunan dari jatuh tempo.

## 7. Model data

| Tabel | Kolom penting |
| --- | --- |
| users | id, nama, email, no\_hp, password, role (pembeli/admin/pemilik) |
| kavlings | id, kode, blok, nomor, luas\_m2, harga, status, keterangan, aktif |
| opsi\_cicilan | id, kavling\_id (kosong = berlaku umum), dp\_persen, tenor\_bulan, aktif |
| pemesanan | id, kode, user\_id, kavling\_id, metode (cash/cicil), harga\_terkunci, dp\_persen, tenor\_bulan, nominal\_angsuran, status, tgl\_pesan, alasan\_batal |
| tagihan | id, pemesanan\_id, jenis (cash/dp/angsuran), urutan, jatuh\_tempo, nominal, status |
| pembayaran | id, tagihan\_id, nominal\_pokok, denda, total, bukti\_path, tgl\_upload, status (menunggu/terverifikasi/ditolak), alasan\_tolak, diverifikasi\_oleh, tgl\_verifikasi, no\_kwitansi |
| pengaturan | kunci, nilai (denda\_persen\_per\_minggu, denda\_maks\_persen, masa\_tenggang\_hari, rekening, batas\_bayar\_pesanan\_hari) |
| log\_aktivitas | id, user\_id, aksi, objek, waktu |

## 8. Daftar halaman

**Pembeli**: registrasi dan login, denah kavling, detail dan form pesan (pilih Cash atau Cicil, simulasi), pesanan saya (jadwal dan status tagihan), unggah bukti bayar, kwitansi, profil.

**Admin**: dashboard, kelola kavling, opsi DP dan tenor, daftar pesanan, verifikasi pembayaran, tunggakan, laporan, pengaturan (denda, rekening, batas waktu bayar), kelola pengguna.

## 9. Kebutuhan non-fungsional

- **Keamanan**: password di-hash, proteksi CSRF, pembatasan akses per peran di sisi server, validasi tipe dan ukuran file bukti, bukti disimpan di storage privat, HTTPS wajib.
- **Integritas data**: pembuatan pesanan dan pengubahan status kavling memakai transaksi database agar tidak terjadi pesanan ganda.
- **Tampilan**: responsif untuk HP, bahasa Indonesia, mata uang Rupiah, zona waktu Asia/Jakarta.
- **Keandalan**: backup database rutin; scheduler harian untuk memperbarui status terlambat dan denda.
- **Jejak audit**: aksi admin yang mengubah uang atau harga tercatat.
- **Kinerja**: halaman utama terbuka kurang dari 3 detik pada koneksi seluler biasa untuk beban usaha kecil.

## 10. Teknologi (usulan)

- Laravel (versi stabil terbaru) dan MySQL
- Blade dengan Tailwind CSS untuk tampilan
- dompdf untuk kwitansi PDF; maatwebsite/excel untuk ekspor Excel
- Laravel Scheduler (cron harian); hosting harus mendukung cron job dan HTTPS
- Hosting dan domain ditentukan terpisah

## 11. Kriteria penerimaan

1. Pesanan cash: pesan, unggah bukti, verifikasi admin, lalu kwitansi terbit memuat blok, luas m², dan harga; kavling berstatus terjual.
2. Harga Rp 135.000.000, DP 20%, tenor 12 bulan menghasilkan DP Rp 27.000.000, angsuran Rp 9.000.000, dan 13 tagihan (1 DP + 12 angsuran).
3. Angsuran Rp 9.000.000 yang terlambat 10 hari menampilkan denda Rp 18.000 dan total Rp 9.018.000.
4. Dua pembeli memesan kavling yang sama bersamaan: hanya satu pesanan berhasil.
5. Pembeli A tidak dapat membuka pesanan atau kwitansi pembeli B, termasuk lewat URL langsung.
6. Bukti yang ditolak dapat diunggah ulang, dan statusnya kembali menjadi menunggu verifikasi.
7. Setelah semua tagihan lunas, status pesanan menjadi lunas.
8. Perubahan persentase denda oleh admin berlaku untuk perhitungan berikutnya tanpa mengubah kwitansi yang sudah terbit.

## 12. Tahapan pengerjaan

- **Fase 1 (inti)**: akun, kavling, opsi DP dan tenor, pemesanan, pembayaran manual, verifikasi, kwitansi, denda.
- **Fase 2**: dashboard lengkap, laporan dan ekspor, tautan WhatsApp, log aktivitas, reset password.
- **Fase 3**: pengujian dengan data nyata, perbaikan, dan serah terima.
