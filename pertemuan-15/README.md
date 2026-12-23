# P15 - Laporan Lanjutan, Pencetakan, dan Penguatan Arsitektur MVC

## A. Validasi Baseline P14

| Komponen | Hasil Pemeriksaan | Status |
| --- | --- | --- |
| Sumber artefak P14 | Disalin dari folder pertemuan-14 | Sesuai |
| Workspace dan konfigurasi | base_url disesuaikan dengan folder workspace | Sesuai |
| Struktur aplikasi dan MVC | Ada Model, View, Controller, config, dan helper | Sesuai |
| Koneksi basis data | Menggunakan MySQLi | Sesuai |
| Route Laporan Sewa | admin/laporan/sewa | Sesuai |
| Controller Laporan Sewa | Laporan_controller method sewa() | Sesuai |
| Model pengolahan laporan | getLaporanTransaksi() tertulis dua kali, salinan kedua dihapus | Sesuai |
| View Laporan Sewa | admin/laporan_sewa.php | Sesuai |
| Fitur P1–P14 | Dipertahankan | Sesuai |
| Pengujian kondisi awal | Berhasil | Sesuai |

**Temuan dan perbaikan:**
- Di Dasbor_model.php ada method getLaporanTransaksi() yang dobel. Salinan kedua sudah dihapus.

**Status Baseline P14:** Siap Digunakan

## B. Analisis Kebutuhan Laporan Lanjutan dan Pencetakan

### B.1. Kebutuhan Laporan Lanjutan
Laporan Sewa dari P14 dilanjutkan dan tetap bisa disaring per periode. Isinya:
1. Periode laporan.
2. Rincian transaksi penyewaan.
3. Jumlah transaksi.
4. Total pembayaran sewa.
5. Total denda.

### B.2. Kebutuhan Keluaran Cetak
1. Periodenya sama dengan laporan di layar.
2. Menampilkan rincian dan rekap.
3. Memakai CSS @media print.
4. Memakai window.print().
5. Menu dan tombol tidak ikut tercetak.
6. Hanya bisa diakses admin.

### B.3. Pemetaan Kebutuhan ke Komponen MVC

| Komponen | Tanggung Jawab |
| --- | --- |
| Model | Mengambil dan mengolah data laporan |
| Controller | Mengatur akses, tanggal, dan data |
| View | Menampilkan laporan dan halaman cetak |

### B.4. Komponen yang Digunakan

| Komponen | File/Method | Rencana Penggunaan |
| --- | --- | --- |
| Model | Dasbor_model::getLaporanTransaksi() | Dipakai kembali |
| Controller | Laporan_controller::sewa() | Disesuaikan |
| Controller | Laporan_controller::cetakSewa() | Menangani cetak |
| Controller | Laporan_controller::ambilDataLaporanSewa() | Menyiapkan data dan rekap |
| View | admin/laporan_sewa.php | Laporan dan tombol cetak |
| View | admin/laporan_sewa_cetak.php | Halaman siap cetak |
| Route | admin/laporan/sewa/cetak | Mengakses halaman cetak |

### B.5. Ketentuan Pengembangan
- Memakai Model laporan P14.
- Fitur P1–P14 tetap dipertahankan.
- Filter laporan dan cetak sama.
- Akses hanya untuk admin.
- Tidak menambah fitur di luar P15.
- Tidak mengubah struktur basis data.

## C. Pengolahan Data Laporan untuk Keluaran Cetak

### C.1. Model yang Digunakan
File `application/models/Dasbor_model.php`, method `getLaporanTransaksi($tanggalMulai, $tanggalSelesai)`.

### C.2. Teknik Pengolahan Data
1. MySQLi untuk koneksi basis data.
2. Prepared statement untuk parameter tanggal.
3. INNER JOIN untuk mengambil data penyewa.
4. Subquery untuk kendaraan, pembayaran valid, dan denda.
5. COUNT() dan SUM() untuk menghitung.
6. Filter berdasarkan tanggal mulai sewa.

### C.3. Hasil Pemeriksaan
- Periode yang diperiksa: Periode yang memiliki transaksi dan periode tanpa transaksi
- Kondisi data: Data tersedia dan data kosong
- Kesesuaian data transaksi: Sesuai
- Kesesuaian jumlah kendaraan: Sesuai
- Kesesuaian pembayaran dan denda: Sesuai
- Temuan atau perbaikan: Method dobel sudah dihapus.

### C.4. Kesimpulan
Model laporan Sewa dipakai kembali untuk halaman laporan dan cetak. Hasil pengujian berhasil.

## D. Pengembangan Controller Laporan dan Keluaran Cetak

### D.1. Berkas dan Method
File `application/controllers/Laporan_controller.php`:
- `sewa()` menampilkan halaman laporan.
- `cetakSewa()` menampilkan halaman cetak.
- `ambilDataLaporanSewa()` menyiapkan filter, data, dan rekap.
- `validasiTanggal()` memeriksa tanggal.
- `wajibMetode()` membatasi metode HTTP.

### D.2. Pengendalian Permintaan
- Cek login admin.
- Hanya menerima metode GET.
- Cek format tanggal.
- Tanggal mulai tidak boleh melebihi tanggal selesai.
- Menampilkan pesan jika data gagal diambil.

### D.3. Pengolahan dan Penyajian Data
Data diambil dari `Dasbor_model::getLaporanTransaksi()`, lalu Controller menghitung total pembayaran sewa dan total denda. Data yang sama dipakai untuk layar dan cetak.

### D.4. Hasil Pengujian
- Halaman Laporan Sewa: Berhasil
- Filter periode: Berhasil
- Validasi tanggal: Berhasil
- Periode tanpa transaksi: Berhasil
- Pengendalian akses: Berhasil
- Kesesuaian data dan rekap: Berhasil

Temuan atau perbaikan: Tidak ada

### D.5. Kesimpulan
Controller sudah disiapkan untuk mengelola laporan dan cetak dengan data yang sama. Hasil pengujian berhasil.

### E.3. Pemeriksaan Route dan Navigasi

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
| --- | --- | --- | --- |
| 1 | Pemetaan route laporan | Berhasil | Sesuai |
| 2 | Pemanggilan method `sewa()` | Berhasil | Sesuai |
| 3 | Tautan menu Laporan | Berhasil | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Berhasil | Sesuai |
| 5 | Route dan menu P1–P14 | Berhasil | Sesuai |
| 6 | Pengendalian akses admin | Berhasil | Sesuai |

**Catatan temuan dan perbaikan:**
- Tidak ada

**Status Pemeriksaan E.3:** Sesuai

## F. Pengembangan View Laporan dan Keluaran Cetak

### F.1. Perubahan View Laporan
File `application/views/admin/laporan_sewa.php`:
- Menambah tombol Cetak Laporan.
- Mengirim tanggal mulai dan selesai ke route cetak.
- Halaman cetak dibuka di tab baru.

### F.2. View Keluaran Cetak
File baru `application/views/admin/laporan_sewa_cetak.php` berisi judul, periode, total pembayaran, total denda, jumlah transaksi, dan rincian transaksi. Kertas diatur A4 landscape dengan @page, tampilan cetak diatur dengan @media print, dan dicetak dengan window.print().

### F.3. Hasil Pengujian
- Tombol Cetak Laporan: Berhasil
- Penerusan periode: Berhasil
- Kesesuaian rekap: Berhasil
- Kesesuaian rincian transaksi: Berhasil
- Data kosong: Berhasil
- Pratinjau cetak: Berhasil
- Simpan PDF: Berhasil
- Akses route cetak: Berhasil

Temuan atau perbaikan: Tidak ada

### F.4. Kesimpulan
View laporan dan cetak dibuat agar menampilkan data sesuai periode. Hasil pengujian berhasil.

## Penguatan Arsitektur MVC

### Alur Pemrosesan Aplikasi
Admin membuka URL, lalu `index.php` menerima permintaan. Router mencocokkan URL dengan route dan memanggil Controller. Controller meminta data ke Model, Model mengambilnya dari basis data, lalu Controller mengirim hasilnya ke View.

### Pemisahan Tanggung Jawab
- Front Controller: pintu masuk semua permintaan.
- Router: menentukan Controller dan method.
- Controller: cek akses, cek tanggal, dan mengatur alur.
- Model: menjalankan query.
- View: menampilkan data.

### Pemetaan Homemade MVC dengan CodeIgniter 3

| Komponen | Homemade MVC DPWL | CodeIgniter 3 |
| --- | --- | --- |
| Front Controller | index.php | index.php |
| Routing | system/core/Router.php, application/config/routes.php | system/core/Router.php, application/config/routes.php |
| Controller | application/controllers/ | application/controllers/ |
| Model | application/models/ | application/models/ |
| View | application/views/ | application/views/ |
| Konfigurasi | application/config/ | application/config/ |

### Kesimpulan
Dengan MVC, kode jadi lebih rapi karena tiap bagian punya tugas sendiri. Konsep ini membantu saat nanti belajar framework seperti CodeIgniter.