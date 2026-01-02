<?php
// Matikan error HTML
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start();

header('Content-Type: application/json');

try {
    include '../../config/database.php';

    if (!$koneksi) throw new Exception("Koneksi database gagal");

    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime("-1 day"));
    $this_month = date('m');
    $this_year = date('Y');

    // 1. KPI CARDS
    // A. Omset & Voucher Hari Ini
    $qHariIni = mysqli_query($koneksi, "SELECT IFNULL(SUM(omset_bruto),0) as omset, IFNULL(SUM(jml_voucher),0) as voucher FROM laporan_harian WHERE tanggal_laporan = '$today'");
    $dHariIni = mysqli_fetch_assoc($qHariIni);
    
    // B. Omset Kemarin (Untuk Tren Persentase)
    $qKemarin = mysqli_query($koneksi, "SELECT IFNULL(SUM(omset_bruto),0) as omset FROM laporan_harian WHERE tanggal_laporan = '$yesterday'");
    $dKemarin = mysqli_fetch_assoc($qKemarin);

    // C. Total Kasbon Belum Lunas
    $qKasbon = mysqli_query($koneksi, "SELECT IFNULL(SUM(nominal),0) as total FROM kasbon WHERE status_pelunasan = 'Belum'");
    $dKasbon = mysqli_fetch_assoc($qKasbon);

    // D. Total Tabungan (Akumulasi Potongan Simpanan + Setoran Sukarela)
    // 1. Hitung akumulasi simpanan wajib saja dari laporan harian
    $qTabunganMasuk = mysqli_query($koneksi, "
        SELECT IFNULL(SUM(potongan_simpanan_wajib), 0) as total_masuk 
        FROM laporan_harian
    ");
    $dMasuk = mysqli_fetch_assoc($qTabunganMasuk);

    // 2. Hitung akumulasi penarikan/pencairan tabungan (biasanya penarikan simpanan wajib saat resign)
    $qTabunganKeluar = mysqli_query($koneksi, "
        SELECT IFNULL(SUM(nominal), 0) as total_keluar 
        FROM penarikan_tabungan
    ");
    $dKeluar = mysqli_fetch_assoc($qTabunganKeluar);

    // 3. Kalkulasi Saldo Akhir (Hanya Simpanan Wajib - Penarikan)
    $saldoTabunganBersih = (float)$dMasuk['total_masuk'] - (float)$dKeluar['total_keluar'];


    // 2. GRAFIK TREN OMSET (7 HARI TERAKHIR)
    $chartOmset = [];
    for ($i = 6; $i >= 0; $i--) {
        $tgl = date('Y-m-d', strtotime("-$i days"));
        $qTren = mysqli_query($koneksi, "SELECT IFNULL(SUM(omset_bruto),0) as omset FROM laporan_harian WHERE tanggal_laporan = '$tgl'");
        $dTren = mysqli_fetch_assoc($qTren);
        $chartOmset[] = ['tanggal' => $tgl, 'omset' => (float)$dTren['omset']];
    }


    // 3. GRAFIK TOP OUTLET (BULAN INI)
    $qTopOutlet = mysqli_query($koneksi, "
        SELECT mo.nama_outlet, IFNULL(SUM(lh.omset_bruto),0) as omset 
        FROM master_outlet mo
        LEFT JOIN laporan_harian lh ON mo.id_outlet = lh.id_outlet 
            AND MONTH(lh.tanggal_laporan) = '$this_month' AND YEAR(lh.tanggal_laporan) = '$this_year'
        WHERE mo.status = 'Aktif'
        GROUP BY mo.id_outlet 
        ORDER BY omset DESC LIMIT 5
    ");
    $chartOutlet = [];
    while($row = mysqli_fetch_assoc($qTopOutlet)) {
        $chartOutlet[] = ['nama' => $row['nama_outlet'], 'omset' => (float)$row['omset']];
    }


    // 4. MONITORING LAPORAN HARIAN
    // Logic: Ambil semua outlet aktif, cek apakah ada laporan hari ini
    $qMonitoring = mysqli_query($koneksi, "
        SELECT mo.nama_outlet, 
               CASE WHEN lh.id_laporan IS NOT NULL THEN 'Sudah Lapor' ELSE 'Belum Lapor' END as status
        FROM master_outlet mo
        LEFT JOIN laporan_harian lh ON mo.id_outlet = lh.id_outlet AND lh.tanggal_laporan = '$today'
        WHERE mo.status = 'Aktif'
        ORDER BY status DESC, mo.nama_outlet ASC
    ");
    $listMonitoring = [];
    while($row = mysqli_fetch_assoc($qMonitoring)) {
        $listMonitoring[] = $row;
    }


    // 5. TOP 5 KASBON TERTINGGI
    $qTopKasbon = mysqli_query($koneksi, "
        SELECT mk.nama_panggung as nama, SUM(k.nominal) as nominal
        FROM kasbon k
        JOIN master_karyawan mk ON k.id_karyawan = mk.id_karyawan
        WHERE k.status_pelunasan = 'Belum'
        GROUP BY k.id_karyawan
        ORDER BY nominal DESC LIMIT 5
    ");
    $listKasbon = [];
    while($row = mysqli_fetch_assoc($qTopKasbon)) {
        $listKasbon[] = ['nama' => $row['nama'], 'nominal' => (float)$row['nominal']];
    }


    // --- RESPONSE JSON ---
    $response = [
        'omsetHariIni' => (float)$dHariIni['omset'],
        'omsetKemarin' => (float)$dKemarin['omset'],
        'totalVoucher' => (int)$dHariIni['voucher'],
        'totalKasbon'  => (float)$dKasbon['total'],
        'totalTabungan'=> $saldoTabunganBersih,
        'trendOmset7Hari' => $chartOmset,
        'topOutlet' => $chartOutlet,
        'monitoringLaporan' => $listMonitoring,
        'topKasbon' => $listKasbon
    ];

    ob_end_clean();
    echo json_encode(['status' => 'success', 'data' => $response]);

} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>