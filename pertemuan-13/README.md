# pertemuan-13
# P13 - Denda Keterlambatan dan Riwayat Transaksi dengan MVC
## A. Dokumentasi Persiapan Baseline P12
### A.1. Workspace dan Artefak P12
Artefak P12 telah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P13. Pengembangan
dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur dari pertemuan
sebelumnya.
### A.2. Struktur Aplikasi dan Basis Data
Struktur aplikasi homemade MVC dan konfigurasi basis data MySQL telah diperiksa. Tabel yang
digunakan dalam proses denda dan riwayat transaksi meliputi `t_sewa`, `t_pilih`, `t_mobil`,
`t_bayar`, `t_penyewa`, `t_kembali`, dan `t_denda`.
Hasil pemeriksaan konfigurasi dan koneksi basis data:
- Status pemeriksaan: [semua tampil dengan baik sesuai modul].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].

### A.3. Pemeriksaan Fitur Pengembalian P12
Fitur pengembalian kendaraan P12 diperiksa melalui aplikasi. Pemeriksaan mencakup daftar transaksi,
detail pengembalian, informasi penyewa dan kendaraan, pembayaran pelunasan, pencatatan waktu aktual,
kondisi pengembalian, serta pencegahan pemrosesan pengembalian berulang.
Hasil pemeriksaan:
- Status pengujian: [semua tampil tanpa kendala].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].
Data pengembalian pada tabel `t_kembali` digunakan sebagai salah satu sumber data dalam pengembangan
fitur denda P13.

### A.4. Pemeriksaan Relasi Data Transaksi, Pembayaran, dan Pengembalian
Relasi data transaksi, kendaraan, penyewa, pembayaran, pengembalian, dan denda telah diperiksa
berdasarkan struktur basis data aplikasi.
Relasi yang digunakan:
- `t_sewa` dengan `t_pilih` berdasarkan `kode_sewa`.
- `t_pilih` dengan `t_mobil` berdasarkan `no_plat`.
- `t_bayar` dengan transaksi berdasarkan `kode_sewa`.
- `t_kembali` dengan pembayaran berdasarkan `kode_bayar`.
- `t_denda` dengan pengembalian berdasarkan `kode_kembali`.
- `t_sewa` dengan penyewa berdasarkan `user_plg`.
Hasil pemeriksaan:
- Status pemeriksaan:[sudah sesuai dengan yang di modul].
- Temuan: [isi jika terdapat kendala].
- Perbaikan: [isi jika dilakukan].

