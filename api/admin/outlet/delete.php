<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id_outlet'];

$sql = "DELETE FROM master_outlet WHERE id_outlet='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>