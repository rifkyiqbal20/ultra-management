<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);

$tanggal    = $input['tanggal'];
$jenis      = $input['jenis']; // 'Pemasukan' atau 'Pengeluaran'
$kategori   = $input['kategori'];
$nominal    = (float)$input['nominal'];
$keterangan = $input['keterangan'];
$id_outlet  = !empty($input['id_outlet']) ? $input['id_outlet'] : NULL; // Handle NULL

if ($nominal <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Nominal harus lebih dari 0']);
    exit;
}

$sql = "INSERT INTO keuangan_management (tanggal, jenis, kategori, nominal, keterangan, id_outlet, dibuat_oleh) 
        VALUES ('$tanggal', '$jenis', '$kategori', $nominal, '$keterangan', " . ($id_outlet ? "'$id_outlet'" : "NULL") . ", 'Admin')";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
}
?>