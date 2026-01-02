<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = mysqli_real_escape_string($koneksi, $input['id_karyawan']);

// Kita hanya menghapus data kontrak karyawan. 
// Data di master_pribadi (NIK) TIDAK dihapus untuk keperluan arsip/history.
// User login akan terhapus otomatis jika kamu sudah pasang TRIGGER 'auto_delete_user' di database.

$sql = "DELETE FROM master_karyawan WHERE id_karyawan='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Data karyawan berhasil dihapus']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>