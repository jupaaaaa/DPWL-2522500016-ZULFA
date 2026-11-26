<?php 
 
class SerahTerima_model 
{ 
  private mysqli $db; 
 
  public function __construct() 
  { 
    global $db; 
 
    if (!$db instanceof mysqli) { 
      throw new RuntimeException( 
        'Koneksi basis data tidak tersedia.' 
      ); 
    } 
 
    $this->db = $db; 
  } 
/** 
 * Mengambil transaksi yang telah disetujui dan pembayaran DP-nya valid. 
 * Transaksi yang sudah aktif tidak ditampilkan kembali. 
 */ 
public function getDaftarSerahTerima(): array 
{ 
  $sql = "SELECT 
            s.kode_sewa, 
            s.tgl_mulai, 
            s.tgl_selesai, 
            s.wkt_ambil, 
            s.status_sewa, 
            p.user_plg, 
            p.nm_lngkp, 
            p.no_hp, 
            p.ft_ktp, 
            p.ft_sim_a, 
            ( 
              SELECT COUNT(*) 
              FROM t_pilih tp 
              WHERE tp.kode_sewa = s.kode_sewa 
            ) AS jumlah_kendaraan 
          FROM t_sewa s 
          INNER JOIN t_penyewa p 
            ON p.user_plg = s.user_plg 
          WHERE s.status_sewa = 'disetujui' 
            AND EXISTS ( 
              SELECT 1 
              FROM t_bayar b 
              WHERE b.kode_sewa = s.kode_sewa 
                AND b.jns_byr = 'dp' 
                AND b.sttus_byr = 'valid' 
            ) 
          ORDER BY s.tgl_mulai ASC, s.wkt_ambil ASC"; 
 
  $stmt = $this->db->prepare($sql); 
 
  if (!$stmt) { 
    throw new RuntimeException( 
      'Query daftar serah terima gagal disiapkan.' 
    ); 
  } 
 
  if (!$stmt->execute()) { 
    $stmt->close(); 
 
    throw new RuntimeException( 
      'Daftar serah terima gagal diambil.' 
    ); 
  } 
 
  $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 
  $stmt->close(); 
 
  return $daftar; 
}
/** 
 * Mengambil detail transaksi, penyewa, dan pembayaran DP. 
 */ 
public function getDetailSerahTerima(string $kodeSewa): ?array 
{ 
  $kodeSewa = trim($kodeSewa); 
 
  if ($kodeSewa === '') { 
    throw new InvalidArgumentException( 
      'Kode transaksi sewa wajib diisi.' 
    ); 
  } 
 
  $sql = "SELECT 
            s.kode_sewa, 
            s.tgl_mulai, 
            s.tgl_selesai, 
 s.wkt_ambil, 
            s.status_sewa, 
            p.user_plg, 
            p.nm_lngkp, 
            p.nik, 
            p.no_hp, 
            p.almt_lngkp, 
            p.ft_ktp, 
            p.ft_sim_a, 
            b.kode_bayar, 
            b.tgl_wkt_byr, 
            b.nominal AS nominal_dp, 
            b.mtode_byr, 
            b.sttus_byr, 
            b.tgl_wkt_ver 
          FROM t_sewa s 
          INNER JOIN t_penyewa p 
            ON p.user_plg = s.user_plg 
          LEFT JOIN t_bayar b 
            ON b.kode_sewa = s.kode_sewa 
            AND b.jns_byr = 'dp' 
          WHERE s.kode_sewa = ? 
          ORDER BY b.tgl_wkt_byr DESC 
          LIMIT 1"; 
 
  $stmt = $this->db->prepare($sql); 
 
  if (!$stmt) { 
    throw new RuntimeException( 
      'Query detail serah terima gagal disiapkan.' 
    ); 
  } 
 
  $stmt->bind_param('s', $kodeSewa); 
 
  if (!$stmt->execute()) { 
    $stmt->close(); 
 
    throw new RuntimeException( 
      'Detail serah terima gagal diambil.' 
    ); 
  } 
 
  $detail = $stmt->get_result()->fetch_assoc(); 
  $stmt->close(); 
 
  if (!$detail) { 
    return null; 
  } 
 
  $detail['daftar_kendaraan'] = 
    $this->getDaftarKendaraan($kodeSewa); 
 
  return $detail; 
} 
/** 
 * Mengambil seluruh kendaraan yang tercatat pada transaksi. 
 */ 
private function getDaftarKendaraan(string $kodeSewa): array 
{ 
  $sql = "SELECT 
            m.no_plat, 
            m.nm_mobil,
              m.status_unit, 
            p.hrg_sewa, 
            p.n_hari 
          FROM t_pilih p 
          INNER JOIN t_mobil m 
            ON m.no_plat = p.no_plat 
          WHERE p.kode_sewa = ? 
          ORDER BY m.nm_mobil ASC, m.no_plat ASC"; 
 
  $stmt = $this->db->prepare($sql); 
 
  if (!$stmt) { 
    throw new RuntimeException( 
      'Query kendaraan transaksi gagal disiapkan.' 
    ); 
  } 
 
  $stmt->bind_param('s', $kodeSewa); 
 
  if (!$stmt->execute()) { 
    $stmt->close(); 
 
    throw new RuntimeException( 
      'Daftar kendaraan transaksi gagal diambil.' 
    ); 
  } 
 
  $daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 
  $stmt->close(); 
 
  return $daftar; 
} 