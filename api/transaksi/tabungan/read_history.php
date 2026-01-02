<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$id = $_GET['id_karyawan'] ?? '';

if(empty($id)) {
    echo json_encode(['status'=>'error','message'=>'ID kosong']);
    exit;
}

// 1. Ambil Data Masuk (Tabungan Wajib dari Laporan Harian)
$sqlMasuk = "SELECT 
                tanggal_laporan as tanggal,
                potongan_simpanan_wajib as nominal,
                'Masuk' as jenis,
                'Potongan Gaji / Laporan Harian' as keterangan
             FROM laporan_harian 
             WHERE id_karyawan = '$id' AND potongan_simpanan_wajib > 0";

// 2. Ambil Data Keluar (Penarikan)
$sqlKeluar = "SELECT 
                tanggal_penarikan as tanggal,
                nominal,
                'Keluar' as jenis,
                keterangan
              FROM penarikan_tabungan 
              WHERE id_karyawan = '$id'";

// 3. Gabungkan (UNION) dan Urutkan
$sql = "($sqlMasuk) UNION ALL ($sqlKeluar) ORDER BY tanggal DESC";

$query = mysqli_query($koneksi, $sql);
$history = [];

while($row = mysqli_fetch_assoc($query)) {
    $history[] = $row;
}

echo json_encode(['status'=>'success', 'data'=>$history]);
?>