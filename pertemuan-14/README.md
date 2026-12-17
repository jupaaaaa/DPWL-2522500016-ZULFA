# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC

## A. Validasi Baseline P13

| Komponen | Hasil Pemeriksaan | Status |
| --- | --- | --- |
| Sumber artefak P13 | Artefak proyek `DPWL-2522500016-ZULFA` tersedia. | Sesuai |
| Workspace dan konfigurasi | `base_url` memakai folder `dpwl-2522500016`. | Sesuai |
| Struktur aplikasi dan MVC | Model, View, dan Controller terpisah. Tidak ada error sintaks PHP. | Sesuai |
| Koneksi basis data | Memakai MySQLi ke database `db_dpwl_nama123`. | Sesuai |
| Tabel dan relasi basis data | Memakai t_sewa, t_pilih, t_mobil, t_penyewa, t_bayar, t_kembali, dan t_denda. | Sesuai |
| Fitur P1–P13 | Berjalan tanpa error (uji mandiri). | Sesuai |

**Temuan dan perbaikan:**
- Route `admin/penyewa` mengarah ke method `index` yang tidak ada. Route ini tidak dipakai menu, jadi tidak menghambat.

**Status Baseline P13:** Siap Digunakan

**Catatan:** Aplikasi dipakai sebagai dasar pengembangan P14.

## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi

### B.1. Kebutuhan Dasbor
Dasbor menampilkan enam indikator:
1. Total transaksi penyewaan.
2. Total kendaraan yang disewa.
3. Total pembayaran terverifikasi.
4. Total nominal pembayaran terverifikasi.
5. Total transaksi selesai.
6. Total denda tercatat.

Grafik **Doughnut** menampilkan jumlah transaksi per status.

### B.2. Kebutuhan Pengolahan Data
Data diambil dari tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda.

Dasar periode pada kode:
- Transaksi, kendaraan, transaksi selesai, dan denda: `t_sewa.tgl_mulai`.
- Pembayaran: `t_bayar.tgl_wkt_byr`.

Pengolahan memakai JOIN, prepared statement, fungsi agregasi, dan subquery agar data tidak terhitung dua kali.

### B.3. Kebutuhan Laporan
Laporan menampilkan transaksi, penyewa, jumlah kendaraan, status, pembayaran valid, dan denda sesuai periode.

### B.4. Pembagian Tanggung Jawab MVC
- **Model:** mengambil dan mengolah data.
- **Controller:** mengatur akses, memeriksa tanggal, dan menyiapkan data.
- **View:** menampilkan indikator, grafik, filter, dan laporan.

### B.5. Catatan Analisis
- Temuan: teks modul menyebut transaksi selesai dan denda memakai `t_kembali.tgl_wkt_blk`, tetapi kode modul memakai `t_sewa.tgl_mulai`. Aplikasi mengikuti kode modul.
- Perhatian: relasi satu ke banyak bisa membuat hasil JOIN berulang.

**Status Analisis:** Selesai

## C. Implementasi Model

### C.1. Implementasi Model Dasbor
File baru `application/models/Dasbor_model.php` berisi:
- `getRingkasan()`: enam indikator dasbor.
- `getTransaksiPerStatus()`: jumlah transaksi per status.
- `getTransaksiPerPeriode()`: jumlah transaksi per bulan.
- `getPembayaranPerPeriode()`: pembayaran valid per bulan.
- `getLaporanTransaksi()`: data laporan sewa.

## D. Implementasi Controller

### D.1. Pengembangan Controller Admin
`application/controllers/Admin.php` memakai `Dasbor_model`, mewajibkan login admin, hanya menerima GET, memeriksa tanggal, dan mengirim data ke view `admin/index`. Periode awal adalah tanggal 1 bulan ini sampai hari ini.

### D.2. Controller Laporan Transaksi
File baru `application/controllers/Laporan_controller.php` dengan method `sewa()`. Method ini memeriksa login dan tanggal, mengambil laporan, serta menghitung total pembayaran dan denda.

## E. Route dan Navigasi

### E.1. Route Laporan
Ditambahkan route `admin/laporan/sewa` ke `Laporan_controller/sewa`.

### E.2. Menu Laporan
Pada `sidebar.php`, menu Dashboard menjadi Dasbor Analitik dan ditambahkan menu Laporan > Laporan Sewa. Menu lama tetap ada.

### E.3. Pemeriksaan Route dan Navigasi

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | --- | --- | --- |
| 1 | Pemetaan route laporan | Route mengarah ke Laporan_controller/sewa | Sesuai |
| 2 | Pemanggilan method sewa() | Halaman laporan terbuka | Sesuai |
| 3 | Tautan menu Laporan | Menuju admin/laporan/sewa | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menuju admin | Sesuai |
| 5 | Route dan menu P1–P13 | Tetap tersedia | Sesuai |
| 6 | Pengendalian akses admin | Memakai require_admin_login() | Sesuai |

**Catatan temuan dan perbaikan:** Tidak ada.

**Status Pemeriksaan E.3:** Sesuai

## F. Implementasi View

### F.1. View Dasbor Admin
`application/views/admin/index.php` berisi enam indikator, filter periode, grafik Doughnut beserta keterangannya, dan pesan jika data kosong. Grafik memakai Chart.js lokal dari AdminLTE 2.4.18.

**Catatan temuan dan perbaikan:** Tidak ada.

**Status Implementasi:** Selesai

### F.2. View Laporan Sewa
File baru `application/views/admin/laporan_sewa.php` berisi filter periode, total pembayaran valid, total denda, tabel transaksi, dan pesan jika data kosong.

**Catatan temuan dan perbaikan:** Tidak ada.

**Status Implementasi:** Selesai

### F.3. Pengujian View Dasbor dan Laporan Sewa

| No. | Skenario | Hasil Aktual | Status |
| --- | --- | --- | --- |
| 1 | Menampilkan dasbor analitik | Tampil tanpa error | Sesuai |
| 2 | Filter periode dasbor | Data mengikuti periode | Sesuai |
| 3 | Grafik transaksi per status | Grafik tampil | Sesuai |
| 4 | Halaman Laporan Sewa | Tampil tanpa error | Sesuai |
| 5 | Filter periode laporan | Data mengikuti periode | Sesuai |
| 6 | Ringkasan pembayaran dan denda | Tampil sesuai periode | Sesuai |
| 7 | Tabel laporan transaksi | Tampil | Sesuai |
| 8 | Regresi menu dan fitur P1–P13 | Tetap berjalan | Sesuai |

Catatan pengujian:
- Tanggal pengujian: 17 Desember 2026
- Data uji: Periode 2026-12-01 s.d. 2026-12-17, berisi 3 transaksi sewa (1 selesai, 2 aktif) dengan total 3 kendaraan, total pembayaran valid Rp 1.090.000, dan total denda Rp 0.
- Temuan: Tidak ada error.
- Perbaikan: Tidak ada.