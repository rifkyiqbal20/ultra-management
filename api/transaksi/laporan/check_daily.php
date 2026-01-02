<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$tanggal = $_GET['tanggal'] ?? '';

if (empty($tanggal)) {
    echo json_encode([]);
    exit;
}

// AMBIL DATA LENGKAP, BUKAN CUMA ID
$query = mysqli_query($koneksi, "SELECT * FROM laporan_harian WHERE tanggal_laporan = '$tanggal'");

$existing_data = [];
while ($row = mysqli_fetch_assoc($query)) {
    // Gunakan ID Karyawan sebagai Key Array agar mudah dipanggil di JS
    // Contoh: data['EMP001'] = {voucher: 10, omset: 150000, ...}
    $existing_data[$row['id_karyawan']] = $row;
}

echo json_encode($existing_data);
?>