# pertemuan-14
# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC 
## A. Validasi Baseline P13 
| Komponen                    
| Hasil Pemeriksaan | Status | 
| --------------------------- | ----------------- | ------ | 
| Sumber artefak P13          
| ...               
| ...    
| Workspace dan konfigurasi   | ...               
| 
| ...    
| Struktur aplikasi dan MVC   | ...               
| 
| ...    
| Koneksi basis data          
| ...               
| 
| ...    
| Tabel dan relasi basis data | ...               
| 
| ...    
| Fitur P1–P13                
| ...               
| 
| ...    
| 
**Temuan dan perbaikan:** - ... 
**Status Baseline P13:** [Siap Digunakan] 
**Catatan:** ... 
## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi 
### B.1. Kebutuhan Dasbor 
Dasbor menyajikan enam indikator utama: 
1. Total transaksi penyewaan. 
2. Total kendaraan yang disewa. 
3. Total pembayaran terverifikasi. 
4. Total nominal pembayaran terverifikasi. 
5. Total transaksi selesai. 
6. Total denda tercatat. 
Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status. 
### B.2. Kebutuhan Pengolahan Data
Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda 
sesuai relasi basis data aplikasi. 
 
Dasar periode disesuaikan dengan jenis informasi: 
 - Transaksi dan kendaraan: `t_sewa.tgl_mulai`. - Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk`. - Pembayaran: `t_bayar.tgl_wkt_byr`. 
 
Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan 
kemungkinan penggandaan hasil akibat relasi antartabel. 
 
### B.3. Kebutuhan Laporan 
 
Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda 
sesuai ketersediaan data. 
 
Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus 
konsisten dengan data sumber. 
 
### B.4. Pembagian Tanggung Jawab MVC 
 - **Model:** mengambil dan mengolah data dasbor serta laporan. - **Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View. - **View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi. 
 
### B.5. Catatan Analisis 
 - Temuan atau keputusan khusus: [isi jika ada]. - Hal yang perlu diperhatikan saat implementasi: [isi jika ada]. 
 
**Status Analisis:** [Selesai / Perlu Perbaikan] 