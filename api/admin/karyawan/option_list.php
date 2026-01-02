<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

// Sesuaikan path include database dengan struktur folder Anda
// Jika file ini ada di /api/admin/outlet/, maka naik 3 level untuk ke /config/
include '../../../config/database.php'; 

// Query: Ambil ID dan Nama Outlet, HANYA yang statusnya 'Aktif'
// Kita urutkan berdasarkan nama agar dropdown rapi (A-Z)
$sql = "SELECT id_outlet, nama_outlet 
        FROM master_outlet 
        WHERE status = 'Aktif' 
        ORDER BY nama_outlet ASC";

$query = mysqli_query($koneksi, $sql);
$data = [];

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }
    // Return format JSON standar
    echo json_encode(['status' => 'success', 'data' => $data]);
} else {
    // Return jika ada error database
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>