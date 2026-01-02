<?php
// Matikan error HTML agar output JSON bersih
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start();

header('Content-Type: application/json');

try {
    include '../../config/database.php';
    
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // 1. CEK AUTENTIKASI
    if (!isset($_SESSION['id_karyawan'])) {
        throw new Exception('Sesi habis, silakan login ulang');
    }

    $id_karyawan = $_SESSION['id_karyawan'];

    // 2. AMBIL DATA PROFIL KARYAWAN
    $qKaryawan = mysqli_query($koneksi, "SELECT * FROM master_karyawan WHERE id_karyawan = '$id_karyawan'");
    $karyawan = mysqli_fetch_assoc($qKaryawan);

    if (!$karyawan) throw new Exception("Data karyawan tidak ditemukan");

    // 3. HITUNG SALDO TABUNGAN WAJIB (REAL-TIME)
    $qMasuk = mysqli_query($koneksi, "SELECT IFNULL(SUM(potongan_simpanan_wajib),0) as total FROM laporan_harian WHERE id_karyawan = '$id_karyawan'");
    $dMasuk = mysqli_fetch_assoc($qMasuk);

    $qKeluar = mysqli_query($koneksi, "SELECT IFNULL(SUM(nominal),0) as total FROM penarikan_tabungan WHERE id_karyawan = '$id_karyawan'");
    $dKeluar = mysqli_fetch_assoc($qKeluar);

    $saldoTabungan = (float)$dMasuk['total'] - (float)$dKeluar['total'];

    // 4. AMBIL DATA SLIP GAJI (HISTORY)
    $qSlip = mysqli_query($koneksi, "
        SELECT s.*, k.nama_panggung 
        FROM slip_gaji s
        JOIN master_karyawan k ON s.id_karyawan = k.id_karyawan
        WHERE s.id_karyawan = '$id_karyawan' 
        ORDER BY s.periode_tahun DESC, s.periode_bulan DESC
    ");

    $list_slip = [];
    $periodeTerbit = []; // Array untuk mencatat periode yang sudah ada slipnya
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    while($row = mysqli_fetch_assoc($qSlip)) {
        $namaBulan = $bulanIndo[(int)$row['periode_bulan']] ?? 'Bulan';
        $row['periode'] = $namaBulan . " " . $row['periode_tahun'];
        
        $row['detail_potongan'] = json_decode($row['json_detail_potongan'], true) ?? [];
        $row['json_detail_harian'] = json_decode($row['json_detail_harian'], true) ?? [];
        
        $row['nama_karyawan'] = $row['nama_panggung']; 
        $row['tanggal_bayar'] = date('d/m/Y', strtotime($row['tgl_generate']));
        
        $list_slip[] = $row;

        // Catat periode (format: YYYY-MM) agar tidak double dengan laporan_harian
        $periodeTerbit[] = $row['periode_tahun'] . "-" . str_pad($row['periode_bulan'], 2, '0', STR_PAD_LEFT);
    }

    // 5. AMBIL TABUNGAN DARI LAPORAN HARIAN (YANG BELUM JADI SLIP / DATA BERJALAN)
    $list_harian_berjalan = [];
    // Buat filter NOT IN berdasarkan periode slip yang sudah terbit
    $filterPeriode = "";
    if (!empty($periodeTerbit)) {
        $imploded = implode("','", $periodeTerbit);
        $filterPeriode = "AND DATE_FORMAT(tanggal_laporan, '%Y-%m') NOT IN ('$imploded')";
    }

    $qHarian = mysqli_query($koneksi, "
        SELECT tanggal_laporan, potongan_simpanan_wajib as nominal, 'Simpanan Wajib (Berjalan)' as keterangan, 'masuk' as jenis 
        FROM laporan_harian 
        WHERE id_karyawan = '$id_karyawan' 
        AND potongan_simpanan_wajib > 0 
        $filterPeriode 
        ORDER BY tanggal_laporan DESC
    ");

    while($h = mysqli_fetch_assoc($qHarian)) {
        $list_harian_berjalan[] = $h;
    }

    // 6. AMBIL RIWAYAT PENARIKAN TABUNGAN
    $qPenarikan = mysqli_query($koneksi, "
        SELECT tanggal_penarikan as tanggal, nominal, keterangan, 'keluar' as jenis 
        FROM penarikan_tabungan 
        WHERE id_karyawan = '$id_karyawan' 
        ORDER BY tanggal_penarikan DESC
    ");
    $list_penarikan = [];
    while($p = mysqli_fetch_assoc($qPenarikan)) {
        $list_penarikan[] = $p;
    }

    // 7. OUTPUT DATA
    ob_end_clean();
    echo json_encode([
        'status' => 'success',
        'karyawan' => [
            'id' => $karyawan['id_karyawan'],
            'nama' => $karyawan['nama_panggung'] ?: $karyawan['nama_lengkap_ktp'],
            'jabatan' => $karyawan['jabatan']
        ],
        'statistik' => [
            'total_slip' => count($list_slip),
            'saldo_tabungan' => $saldoTabungan
        ],
        'slip_gaji' => $list_slip,
        'penarikan' => $list_penarikan,
        'harian_berjalan' => $list_harian_berjalan // Data simpanan yang belum digenerate slip
    ]);

} catch (Exception $e) {
    ob_end_clean();
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>