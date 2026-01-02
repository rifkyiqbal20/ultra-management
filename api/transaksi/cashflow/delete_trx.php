<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// Ambil input JSON
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id_transaksi'];

if (!$id) {
    echo json_encode(['status' => 'error', 'message' => 'ID Transaksi tidak ditemukan.']);
    exit;
}

mysqli_begin_transaction($koneksi);

try {
    // 1. Ambil data keterangan terlebih dahulu untuk pengecekan
    $sqlCheck = "SELECT keterangan FROM keuangan_management WHERE id_transaksi = '$id'";
    $queryCheck = mysqli_query($koneksi, $sqlCheck);
    $data = mysqli_fetch_assoc($queryCheck);

    if (!$data) {
        throw new Exception("Data transaksi tidak ditemukan di database.");
    }

    $keterangan = $data['keterangan'];

    // 2. LOGIKA PINTU PENJAGA (Proteksi Data Otomatis)
    // Jika mengandung tag [ID: (Kasbon) atau [SLIP:# (Slip Gaji), maka dilarang hapus
    if (strpos($keterangan, '[ID:') !== false || strpos($keterangan, '[SLIP:#') !== false) {
        throw new Exception("Transaksi ini dibuat otomatis oleh sistem. Silakan hapus melalui menu Kasbon atau Slip Gaji agar data tetap sinkron.");
    }

    // 3. Jika lolos pengecekan (Data Manual), lakukan penghapusan
    $sqlDelete = "DELETE FROM keuangan_management WHERE id_transaksi = '$id'";
    
    if (mysqli_query($koneksi, $sqlDelete)) {
        mysqli_commit($koneksi);
        echo json_encode(['status' => 'success', 'message' => 'Transaksi manual berhasil dihapus.']);
    } else {
        throw new Exception("Gagal menghapus data: " . mysqli_error($koneksi));
    }

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>