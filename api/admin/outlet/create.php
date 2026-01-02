<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id     = $input['id_outlet'];
$nama   = $input['nama_outlet'];
$kota   = $input['kota'];
$alamat = $input['alamat'];
$status = $input['status'];

// Insert ke database
$sql = "INSERT INTO master_outlet (id_outlet, nama_outlet, kota, alamat, status, dibuat_kapan, dirubah_kapan) 
        VALUES ('$id', '$nama', '$kota', '$alamat', '$status', NOW(), NOW())";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>