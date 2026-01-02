<?php
// 1. Cegah Output Sampah (HTML Error)
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start(); 

header('Content-Type: application/json');

try {
    include '../../../config/database.php';

    if (!$koneksi) {
        throw new Exception("Koneksi database gagal: " . mysqli_connect_error());
    }

    // 2. Ambil & Validasi Parameter Filter
    // Jika kosong, set default ke bulan ini
    $start_date = !empty($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
    $end_date   = !empty($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
    $kota       = $_GET['kota'] ?? '';

    // Safety check: Jika tanggal tidak valid, paksa default
    if (!strtotime($start_date)) $start_date = date('Y-m-01');
    if (!strtotime($end_date))   $end_date   = date('Y-m-t');

    // 3. Query Data
    $sql = "SELECT 
                mo.id_outlet,
                mo.nama_outlet,
                mo.kota,
                IFNULL(SUM(lh.jml_voucher), 0) as total_voucher
            FROM master_outlet mo
            LEFT JOIN laporan_harian lh ON mo.id_outlet = lh.id_outlet 
                AND lh.tanggal_laporan BETWEEN '$start_date' AND '$end_date'
            WHERE mo.status = 'Aktif'";

    if (!empty($kota)) {
        $sql .= " AND mo.kota = '$kota'";
    }

    $sql .= " GROUP BY mo.id_outlet HAVING total_voucher > 0 ORDER BY total_voucher DESC";

    $query = mysqli_query($koneksi, $sql);
    
    if (!$query) {
        throw new Exception("Query Error: " . mysqli_error($koneksi));
    }

    $data = [];

    // --- KONFIGURASI BIAYA (FIXED) ---
    $HARGA_OMSET     = 225000;
    $BIAYA_CIWOX     = 27500;
    $BIAYA_NAURA     = 27500; // SAMA DENGAN CIWOX
    $BIAYA_KAS       = 5000;
    $BIAYA_PENGAWAS  = 15000;
    // ---------------------------------

    while ($row = mysqli_fetch_assoc($query)) {
        $voucher = (int)$row['total_voucher'];
        
        // Kalkulasi Keuangan
        $omset          = $voucher * $HARGA_OMSET;
        $fee_ciwox      = $voucher * $BIAYA_CIWOX;
        $fee_naura      = $voucher * $BIAYA_NAURA; 
        $kas            = $voucher * $BIAYA_KAS;
        $gaji_pengawas  = $voucher * $BIAYA_PENGAWAS;
        
        $total_pengeluaran = $fee_ciwox + $fee_naura + $kas + $gaji_pengawas;
        $pendapatan_bersih = $omset - $total_pengeluaran;

        // Format Periode Display
        if ($start_date == $end_date) {
             $periodeDisplay = date('d M Y', strtotime($start_date));
        } else {
             $periodeDisplay = date('d M Y', strtotime($start_date)) . " - " . date('d M Y', strtotime($end_date));
        }

        $data[] = [
            'id_outlet' => $row['id_outlet'],
            'nama_outlet' => $row['nama_outlet'],
            'kota' => $row['kota'],
            'periode' => $periodeDisplay,
            'total_voucher' => $voucher,
            'omset' => $omset,
            'rincian' => [
                'fee_ciwox' => $fee_ciwox,
                'fee_naura' => $fee_naura,
                'kas' => $kas,
                'gaji_pengawas' => $gaji_pengawas
            ],
            'total_pengeluaran' => $total_pengeluaran,
            'pendapatan_bersih' => $pendapatan_bersih
        ];
    }

    // 4. Output Bersih
    ob_end_clean(); // Hapus semua output sampah sebelum ini
    echo json_encode(['status' => 'success', 'data' => $data]);

} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>