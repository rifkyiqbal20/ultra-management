<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$query = mysqli_query($koneksi, "SELECT * FROM master_outlet ORDER BY dibuat_kapan DESC");
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
?>