<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id_kasbon'];

mysqli_begin_transaction($koneksi);

try {
    // 1. Hapus data di tabel kasbon
    $sqlDeleteKasbon = "DELETE FROM kasbon WHERE id_kasbon='$id'";
    if (!mysqli_query($koneksi, $sqlDeleteKasbon)) {
        throw new Exception("Gagal menghapus data kasbon: " . mysqli_error($koneksi));
    }

    // 2. TRIGGER OTOMATIS: Hapus juga data terkait di keuangan_management
    // Kita cari berdasarkan tag ID yang kita buat di file create/update sebelumnya
    $sqlDeleteCF = "DELETE FROM keuangan_management 
                    WHERE keterangan LIKE '%[ID:$id]%' 
                    AND kategori = 'Kasbon Karyawan'";
    
    if (!mysqli_query($koneksi, $sqlDeleteCF)) {
        throw new Exception("Gagal menghapus data di Cash Flow: " . mysqli_error($koneksi));
    }

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>