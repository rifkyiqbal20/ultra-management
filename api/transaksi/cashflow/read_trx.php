<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$start     = $_GET['start_date'] ?? date('Y-m-01');
$end       = $_GET['end_date'] ?? date('Y-m-t');
$id_outlet = $_GET['id_outlet'] ?? ''; // Tangkap parameter outlet

// 1. Query Dasar
$sql = "SELECT km.*, mo.nama_outlet 
        FROM keuangan_management km
        LEFT JOIN master_outlet mo ON km.id_outlet = mo.id_outlet
        WHERE km.tanggal BETWEEN '$start' AND '$end'";

// 2. Tambahkan filter outlet jika dipilih
if (!empty($id_outlet)) {
    $sql .= " AND km.id_outlet = '$id_outlet'";
}

// 3. Tambahkan Pengurutan
$sql .= " ORDER BY km.tanggal DESC, km.id_transaksi DESC";

$query = mysqli_query($koneksi, $sql);
$data = [];
while($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $data]);
?>