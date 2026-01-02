<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_user = $input['id_user'];
$level   = $input['level'];
$is_reset= $input['reset_password']; // Boolean true/false

// Query Dasar: Update Level
$sql = "UPDATE users SET level = '$level'";

// Jika Reset Password dicentang
if ($is_reset) {
    $new_pass = md5($input['default_password']);
    $sql .= ", password = '$new_pass'";
}

$sql .= " WHERE id_user = '$id_user'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>