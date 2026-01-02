<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$sql = "SELECT 
            k.*,
            mk.nama_panggung AS nama_karyawan
        FROM kasbon k
        LEFT JOIN master_karyawan mk ON k.id_karyawan = mk.id_karyawan
        ORDER BY k.tanggal_kasbon DESC, k.dibuat_kapan DESC";

$query = mysqli_query($koneksi, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $row['nominal'] = (float)$row['nominal']; // Pastikan angka
    $data[] = $row;
}

echo json_encode($data);
?>