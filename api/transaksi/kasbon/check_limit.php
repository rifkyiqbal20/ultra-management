<?php
// 1. Tahan semua output (termasuk warning/error HTML)
ob_start();

header('Content-Type: application/json');

try {
    // Matikan warning agar tidak merusak JSON
    error_reporting(0); 
    ini_set('display_errors', 0);

    // Gunakan __DIR__ agar path file absolut & akurat
    $configPath = __DIR__ . '/../../../config/database.php';
    
    if (!file_exists($configPath)) {
        throw new Exception("File config database tidak ditemukan");
    }
    include $configPath;

    // Validasi parameter
    $id_karyawan = $_GET['id_karyawan'] ?? '';
    $tanggal     = $_GET['tanggal'] ?? date('Y-m-d');
    $id_kasbon   = $_GET['id_kasbon'] ?? '';

    if (empty($id_karyawan)) {
        throw new Exception("Pilih karyawan dulu");
    }

    $bulan = date('m', strtotime($tanggal));
    $tahun = date('Y', strtotime($tanggal));

    // A. AMBIL BIAYA TETAP (Admin & Salon)
    $qMaster = mysqli_query($koneksi, "SELECT biaya_adm, biaya_salon FROM master_karyawan WHERE id_karyawan = '$id_karyawan'");
    if (!$qMaster) throw new Exception("Karyawan tidak ditemukan");
    
    $master = mysqli_fetch_assoc($qMaster);
    $biaya_tetap = ($master['biaya_adm'] ?? 0) + ($master['biaya_salon'] ?? 0);

    // B. HITUNG PENDAPATAN KOTOR (Omset) & POTONGAN WAJIB
    // Menggunakan IFNULL agar jika null dianggap 0
    $sqlLaporan = "SELECT 
            IFNULL(SUM(omset_bruto), 0) as total_omset,
            IFNULL(SUM(potongan_simpanan_wajib), 0) as total_wajib
        FROM laporan_harian 
        WHERE id_karyawan = '$id_karyawan' 
        AND MONTH(tanggal_laporan) = '$bulan' 
        AND YEAR(tanggal_laporan) = '$tahun'";

    $qLaporan = mysqli_query($koneksi, $sqlLaporan);
    $laporan = mysqli_fetch_assoc($qLaporan);
    $total_omset = (float)$laporan['total_omset'];
    $total_wajib = (float)$laporan['total_wajib'];

    // C. HITUNG KASBON EXISITNG BULAN INI
    $sqlKasbon = "SELECT IFNULL(SUM(nominal), 0) as total_kasbon 
                  FROM kasbon 
                  WHERE id_karyawan = '$id_karyawan' 
                  AND MONTH(tanggal_kasbon) = '$bulan' 
                  AND YEAR(tanggal_kasbon) = '$tahun'";
    
    // Exclude kasbon sendiri saat edit
    if (!empty($id_kasbon)) {
        $sqlKasbon .= " AND id_kasbon != '$id_kasbon'";
    }

    $qKasbon = mysqli_query($koneksi, $sqlKasbon);
    $kasbon = mysqli_fetch_assoc($qKasbon);
    $total_kasbon_existing = (float)$kasbon['total_kasbon'];

    // ==========================================
    // RUMUS BATAS (LIMIT)
    // ==========================================
    
    // 1. Hitung Gaji Bersih Sementara
    $pendapatan_bersih = $total_omset - ($biaya_tetap + $total_wajib);

    // Jika pendapatan nol/minus (belum kerja), limit 0
    if ($pendapatan_bersih <= 0) {
        $response = [
            'limit' => 0,
            'info' => "Pendapatan bulan ini belum cukup (Omset: Rp " . number_format($total_omset, 0, ',', '.') . ")"
        ];
    } else {
        // 2. Plafon Maksimal (85%)
        $plafon_maksimal = $pendapatan_bersih * 0.85;
        
        // 3. Sisa Limit
        $sisa_limit = $plafon_maksimal - $total_kasbon_existing;
        $sisa_limit = max(0, floor($sisa_limit));

        $response = [
            'limit' => $sisa_limit,
            'info' => "Batas Tersedia: Rp " . number_format($sisa_limit, 0, ',', '.') . " (85% dari Gaji)"
        ];
    }

    // --- OUTPUT JSON ---
    // Bersihkan semua output liar sebelumnya
    ob_end_clean(); 
    echo json_encode($response);

} catch (Exception $e) {
    // Jika error, bersihkan output liar dan kirim JSON error yang valid
    ob_end_clean();
    echo json_encode([
        'limit' => 0,
        'info' => "Error: " . $e->getMessage()
    ]);
}
?>