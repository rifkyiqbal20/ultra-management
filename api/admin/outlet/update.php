<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id     = $input['id_outlet'];
$nama   = $input['nama_outlet'];
$kota   = $input['kota'];
$alamat = $input['alamat'];
$status = $input['status'];

$sql = "UPDATE master_outlet SET 
        nama_outlet='$nama', kota='$kota', alamat='$alamat', status='$status', dirubah_kapan=NOW() 
        WHERE id_outlet='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>