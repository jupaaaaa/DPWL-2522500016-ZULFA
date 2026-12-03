# P12 - Penyelesaian atau Pengembalian Objek Transaksi dengan MVC

## A. Dokumentasi Persiapan Baseline P11

### A.1. Workspace dan Artefak P11

Hasil kerja P11 sudah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P12. Pengembangan dilakukan bertahap di atas aplikasi yang sudah ada, jadi struktur dan fitur dari pertemuan sebelumnya tetap dipertahankan.

### A.2. Struktur Aplikasi dan Basis Data

Struktur aplikasi homemade MVC dan koneksi basis data MySQL sudah diperiksa. Tabel yang dipakai untuk proses pengembalian adalah `t_sewa`, `t_pilih`, `t_mobil`, `t_bayar`, `t_penyewa`, dan `t_kembali`.

Kolom `stts_blk` pada tabel `t_kembali` diubah agar bisa menyimpan tiga kondisi pengembalian, yaitu `normal`, `terlambat`, dan `rusak`, dengan perintah `ALTER TABLE t_kembali MODIFY COLUMN stts_blk ENUM('normal','terlambat','rusak') ... DEFAULT 'normal'`.

### A.3. Pemeriksaan Fitur Serah Terima P11

Fitur serah terima P11 sudah diperiksa lewat aplikasi: daftar transaksi, detail transaksi, informasi penyewa dan kendaraan, proses konfirmasi, pencatatan waktu pengambilan, perubahan status, dan pencegahan proses ulang.

Hasil pemeriksaan:

- Status pengujian: semua fitur tampil dan berjalan tanpa kendala dan error.
- Temuan: tidak ada kendala.
- Perbaikan: tidak ada perbaikan yang dilakukan.

### A.4. Pemeriksaan Fitur Pembayaran dan Pelunasan

Fitur pembayaran DP, verifikasi pembayaran, dan pelunasan sudah diperiksa lewat aplikasi. Yang dicek: nominal pembayaran, jenis pembayaran, status verifikasi, keterkaitan pembayaran dengan transaksi, perubahan status transaksi, dan tampilan informasi pembayaran.

Hasil pemeriksaan:

- Status pengujian: semua berjalan sesuai yang dijelaskan di modul.
- Temuan: tidak ada kendala.
- Perbaikan: tidak ada perbaikan yang dilakukan.

### A.5. Dokumentasi dan Repositori Git

Dokumentasi P12 ditulis di `pertemuan-12\README.md`. Workspace `dpwl-nim\` dipakai untuk mengembangkan aplikasi, sedangkan hasil kerjanya disimpan di folder `pertemuan-12\`.

Versi pekerjaan disimpan bertahap dengan Git memakai perintah `git add .`, `git commit -m`, dan `git push`.

---

## B. Analisis Persyaratan Pengembalian Kendaraan

P12 membuat proses pengembalian kendaraan untuk transaksi yang pembayarannya sudah lengkap, yaitu pembayaran DP dan pelunasan sudah diverifikasi valid. Transaksi yang bisa diproses harus berstatus `lunas` dan belum pernah dicatat pengembaliannya.

Proses ini memakai tabel `t_sewa`, `t_bayar`, `t_penyewa`, `t_pilih`, `t_mobil`, dan `t_kembali`. Pengembalian dicatat per transaksi, dengan satu baris di tabel `t_kembali`. Isinya: waktu pengembalian sebenarnya, kondisi pengembalian, keterangan, dan kode pembayaran pelunasan.

Ada tiga kondisi pengembalian:

- `normal`: status transaksi menjadi `selesai`, kendaraan menjadi `tersedia`.
- `terlambat`: status transaksi tetap `lunas` karena menunggu proses denda di P13, kendaraan menjadi `tersedia`.
- `rusak`: status transaksi menjadi `selesai`, semua kendaraan dalam transaksi menjadi `tidaktersedia`.

Pembagian tugas MVC: Model mengelola pengambilan, pengecekan, dan penyimpanan data. Controller mengatur permintaan, akses admin, dan alur proses. View menampilkan informasi dan formulir pengembalian.

Analisis ini menjadi dasar pengerjaan bagian C sampai F. Pencatatan denda dan riwayat transaksi tidak termasuk dalam P12.

---

## C. Implementasi Model Pengembalian

### File yang Dikerjakan

`application/models/Pengembalian_model.php`

Model Pengembalian bertugas mengambil data transaksi yang siap dikembalikan, mengambil detail transaksi, membuat kode pengembalian, memeriksa syarat pengembalian, menyimpan data pengembalian, dan memperbarui status transaksi serta kendaraan.

### Method Model

| Method | Tugas |
|---|---|
| `__construct()` | Menyiapkan koneksi basis data MySQLi. |
| `getDaftarPengembalian()` | Mengambil daftar transaksi yang memenuhi syarat pengembalian. |
| `getDetailPengembalian()` | Mengambil detail transaksi, penyewa, pembayaran pelunasan, dan kendaraan. |
| `getDaftarKendaraan()` | Mengambil daftar kendaraan dalam satu transaksi. |
| `buatKodePengembalian()` | Membuat kode pengembalian berformat `RET/YYYYMMDD/NN`. |
| `prosesPengembalian()` | Memeriksa syarat, menyimpan data pengembalian, lalu memperbarui status transaksi dan kendaraan. |

### Implementasi Basis Data

- Semua pengambilan dan pengolahan data memakai prepared statement MySQLi.
- Data transaksi, penyewa, pembayaran, dan kendaraan diambil lewat kueri lintas tabel.
- Penyimpanan memakai transaksi basis data (`begin_transaction()`, `commit()`, `rollback()`) supaya perubahan data tidak tersimpan setengah-setengah.

### Status Implementasi dan Pemeriksaan

- [x] Model Pengembalian sudah dibuat.
- [x] Pemeriksaan sintaks PHP sudah dilakukan.
- [x] Pengujian fungsional semua skenario pengembalian (hasilnya ada di F.7).
- [x] Pemeriksaan data pada tabel `t_kembali`, `t_sewa`, dan `t_mobil` (hasilnya ada di F.7).

---

## D. Implementasi Controller Pengembalian

### File yang Dikerjakan

`application/controllers/Pengembalian_controller.php`

Controller Pengembalian menangani permintaan untuk menampilkan daftar transaksi, menampilkan detail transaksi, dan memproses pengembalian kendaraan. Data diambil dan diproses lewat `Pengembalian_model`.

### Method Controller

| Method | Tugas |
|---|---|
| `__construct()` | Memuat helper login dan membuat objek `Pengembalian_model`. |
| `index()` | Menampilkan daftar transaksi yang siap dikembalikan. |
| `detail()` | Menampilkan detail transaksi berdasarkan kode sewa. |
| `proses()` | Menerima data formulir lalu meminta Model memproses pengembalian. |
| `wajibMetode()` | Membatasi metode HTTP (GET atau POST). |
| `redirectDenganPesan()` | Menyimpan pesan notifikasi dan mengalihkan halaman (pola PRG). |

### Pengendalian Akses dan Permintaan

- Akses dibatasi untuk admin dengan `require_admin_login()`.
- Halaman daftar dan detail memakai metode GET.
- Proses pengembalian memakai metode POST.
- Pesan hasil proses disimpan di session `flash_pengembalian`.
- Setelah proses, admin dialihkan ke halaman lain dengan pola Post-Redirect-Get (PRG).
- Pemeriksaan syarat bisnis dan pencegahan pengembalian ganda tetap dilakukan oleh Model.

### Status Implementasi dan Pemeriksaan

- [x] Controller Pengembalian sudah dibuat.
- [x] Pemanggilan method Controller ke Model sudah diperiksa.
- [x] Pemeriksaan sintaks PHP sudah dilakukan.
- [x] Pengujian fungsional lewat aplikasi setelah Route dan View selesai (hasilnya ada di F.7).

---

## E. Integrasi Route dan Menu Pengembalian Kendaraan

### File yang Diubah

1. `application/config/routes.php`
2. `application/views/templates/sidebar.php`

### Implementasi Route

Ditambahkan tiga route yang menghubungkan URL dengan `Pengembalian_controller`:

| URL | Controller dan Method |
|---|---|
| `admin/pengembalian` | `Pengembalian_controller/index` |
| `admin/pengembalian/detail/(:any)` | `Pengembalian_controller/detail/$1` |
| `admin/pengembalian/proses/(:any)` | `Pengembalian_controller/proses/$1` |

### Implementasi Menu

Ditambahkan menu **Pengembalian Kendaraan** di sidebar admin, setelah menu Pelunasan Transaksi. Menu ini menuju `admin/pengembalian`.

### Pemeriksaan

- [x] Ketiga route sudah diperiksa.
- [x] Nama Controller dan method sudah sesuai.
- [x] Tautan menu Pengembalian Kendaraan sudah diperiksa.
- [x] Pengujian navigasi lewat browser setelah View selesai (hasilnya ada di F.7).

---

## F. Implementasi View Pengembalian Kendaraan

### F.1. View Daftar Pengembalian

Berkas `application/views/admin/pengembalian.php` dibuat untuk menampilkan daftar transaksi yang siap dikembalikan. Isinya: kode transaksi, nama penyewa, nomor HP, periode sewa, kode dan nominal pelunasan, serta jumlah kendaraan. Setiap baris punya tombol **Detail / Proses** menuju halaman detail.

### F.2. View Detail Pengembalian

Berkas `application/views/admin/pengembalian_detail.php` dibuat untuk menampilkan detail transaksi, informasi pembayaran pelunasan, daftar kendaraan, dan formulir pencatatan pengembalian.

### F.3. Menampilkan Informasi Transaksi dan Seluruh Kendaraan

Halaman detail menampilkan informasi transaksi, identitas penyewa, periode sewa, tanggal dan waktu pengambilan, serta status transaksi. Data ini datang dari variabel `$detail` yang dikirim Controller.

Semua kendaraan dalam transaksi ditampilkan lewat `$daftarKendaraan`: nomor polisi, nama kendaraan, tarif per hari, lama sewa, dan status kendaraan.

Pengembalian dicatat untuk seluruh kendaraan dalam satu transaksi, jadi admin perlu memeriksa semua kendaraan sebelum menentukan kondisi pengembalian.

### F.4. Menampilkan Informasi Pembayaran Pelunasan

Halaman detail menampilkan kode pembayaran, tanggal pembayaran, nominal pelunasan, metode pembayaran, dan status pembayaran. Datanya diterima lewat `$detail` dari Controller.

Kode pembayaran pelunasan dikirim lewat input tersembunyi `kode_bayar` di formulir. Model tetap memeriksa bahwa pembayaran itu valid, milik transaksi yang diproses, dan belum pernah dipakai untuk pengembalian.

### F.5. Menampilkan Formulir dan Persyaratan Pengembalian

Formulir pengembalian hanya muncul jika transaksi berstatus `lunas`, kode pembayaran pelunasan ada, dan daftar kendaraan tidak kosong.

Formulir punya pilihan kondisi `normal`, `terlambat`, `rusak`, dan kolom keterangan yang wajib diisi (maksimal 255 karakter). Data dikirim dengan metode POST ke route proses pengembalian. Atribut `required` dan `maxlength` membantu pengecekan di browser, sedangkan pengecekan akhir tetap dilakukan Model.

### F.6. Menampilkan Kondisi Kendaraan dan Keterangan Pengembalian

- Kondisi `normal`: status transaksi menjadi `selesai`, semua kendaraan menjadi `tersedia`.
- Kondisi `terlambat`: status transaksi tetap `lunas` sampai denda diterbitkan dan dibayar di P13, semua kendaraan menjadi `tersedia`.
- Kondisi `rusak`: status transaksi menjadi `selesai`, semua kendaraan dalam transaksi menjadi `tidaktersedia`.

Keterangan wajib diisi, maksimal 255 karakter. Jika salah satu kendaraan rusak, semua kendaraan dalam transaksi sementara menjadi tidak tersedia. Admin bisa mengubah status kendaraan yang tidak bermasalah lewat Manajemen Kendaraan.

### F.7. Pengujian Integrasi View, Controller, dan Model

Pengujian dilakukan lewat aplikasi memakai akun admin. Pemeriksaan basis data dilakukan di phpMyAdmin dengan mencocokkan tabel `t_kembali`, `t_sewa`, dan `t_mobil`.

#### Hasil Pengujian

| No. | Skenario | Hasil Aktual | Status |
|---|---|---|---|
| 1 | Menampilkan daftar transaksi siap dikembalikan | Daftar menampilkan transaksi `lunas` yang DP dan pelunasannya valid, dengan data yang benar. | Berhasil |
| 2 | Menampilkan detail transaksi dan seluruh kendaraan | Detail menampilkan data penyewa, pembayaran pelunasan, semua kendaraan, dan formulir pengembalian. | Berhasil |
| 3 | Pengembalian normal | Muncul pesan sukses. `t_kembali` bertambah satu baris, `status_sewa` menjadi `selesai`, `status_unit` menjadi `tersedia`. | Berhasil |
| 4 | Pengembalian terlambat | `t_kembali` tercatat `terlambat`, `status_sewa` tetap `lunas`, `status_unit` menjadi `tersedia`. Pesan menyebut menunggu denda P13. | Berhasil |
| 5 | Pengembalian rusak | `t_kembali` tercatat `rusak`, `status_sewa` menjadi `selesai`, semua `status_unit` menjadi `tidaktersedia`. | Berhasil |
| 6 | Transaksi belum lunas | Transaksi tidak muncul di daftar. Jika detail dibuka langsung lewat URL, muncul pesan data tidak ditemukan (HTTP 404). | Berhasil |
| 7 | Pembayaran pelunasan tidak valid atau bukan milik transaksi | Proses ditolak dengan pesan pembayaran pelunasan tidak ditemukan atau belum valid. Tidak ada data yang berubah. | Berhasil |
| 8 | Pembayaran pelunasan sudah digunakan | Pengembalian ulang ditolak. Tidak ada baris ganda di `t_kembali`. | Berhasil |
| 9 | Transaksi tanpa kendaraan | Proses ditolak dengan pesan transaksi tidak punya kendaraan untuk dikembalikan. | Berhasil |
| 10 | Keterangan kosong | Browser menolak karena kolom `required`. Jika dikirim lewat POST, Model menolak dengan pesan keterangan wajib diisi. | Berhasil |
| 11 | Keterangan melebihi 255 karakter | Browser membatasi lewat `maxlength`. Jika dikirim lewat POST, Model menolak dengan pesan maksimal 255 karakter. | Berhasil |
| 12 | Kegagalan penyimpanan dan rollback | Belum diuji langsung. Mekanisme `begin_transaction()`, `commit()`, dan `rollback()` sudah ada di Model. | Belum diuji |

#### Pemeriksaan Basis Data

Pemeriksaan di phpMyAdmin dilakukan pada:

- `t_kembali`: kode pengembalian, waktu, status, keterangan, dan kode pembayaran tercatat dengan benar.
- `t_sewa`: status transaksi berubah sesuai kondisi pengembalian.
- `t_mobil`: status semua kendaraan dalam transaksi berubah sesuai kondisi pengembalian.

Satu transaksi hanya punya satu catatan pengembalian, dan satu kode pembayaran pelunasan tidak dipakai lagi.

#### Catatan Pengujian dan Debugging

| Berkas | Error yang muncul | Penyebab | Perbaikan |
|---|---|---|---|
| `Pengembalian_controller.php` | `Unclosed '{' on line 6` | Kurung penutup class `}` belum ada di akhir berkas. | Menambahkan `}` di baris paling akhir. |
| `Pengembalian_model.php` | `unexpected token "public"` | Kurung `}` setelah constructor menutup class terlalu cepat, sehingga method berikutnya berada di luar class. | Menghapus `}` itu dan memindahkan penutup class ke akhir berkas. |
| `Pengembalian_model.php` | `unexpected token "**"` | Komentar `/**` kehilangan garis miring `/` di awal. | Memperbaiki menjadi `/**`. |
| `pengembalian.php` (view) | Error karena kurang penutup di akhir berkas | Ada kurung atau tag penutup yang belum ditulis. | Menambahkan penutup yang kurang, lalu halaman diuji ulang. |

Setelah semua perbaikan, halaman diuji ulang dan berjalan normal.

**Kesimpulan Pengujian:**

Semua tampilan dan proses berjalan sesuai modul. Sempat ada error sintaks karena kurung penutup yang kurang di beberapa berkas, dan semuanya sudah diperbaiki.

