<?php
// Matikan error HTML agar JSON aman
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

try {
    // Sesuaikan path ke config database (naik 3 level folder)
    include '../../../config/database.php';

    // Cek koneksi database
    if (!$koneksi) {
        throw new Exception("Koneksi database gagal: " . mysqli_connect_error());
    }

    // Query mengambil semua outlet yang Aktif
    // Diurutkan berdasarkan nama outlet agar rapi di dropdown
    $query = "SELECT id_outlet, nama_outlet, kota 
              FROM master_outlet 
              WHERE status = 'Aktif' 
              ORDER BY nama_outlet ASC";
    
    $result = mysqli_query($koneksi, $query);
    
    if (!$result) {
        throw new Exception("Error Query: " . mysqli_error($koneksi));
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    // Mengembalikan JSON array murni: [{id_outlet: "...", nama_outlet: "...", kota: "..."}, ...]
    // Sesuai format yang diharapkan oleh fetchOutletList() di JS
    echo json_encode($data);

} catch (Exception $e) {
    // Jika error, kirim status 500 dan pesan error
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>