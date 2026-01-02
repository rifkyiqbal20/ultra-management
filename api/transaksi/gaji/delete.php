<?php
header('Content-Type: application/json');
include '../../../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$id_slip = $input['id_slip'] ?? '';

if (empty($id_slip)) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak ditemukan']);
    exit;
}

mysqli_begin_transaction($koneksi);

try {
    // 1. AMBIL INFO SLIP SEBELUM DIHAPUS
    $qCek = mysqli_query($koneksi, "SELECT id_karyawan, periode_bulan, periode_tahun, tgl_generate, json_detail_potongan FROM slip_gaji WHERE id_slip = '$id_slip'");
    $slip = mysqli_fetch_assoc($qCek);
    
    if (!$slip) throw new Exception("Slip gaji tidak ditemukan");

    $id_karyawan = $slip['id_karyawan'];
    $bulan = $slip['periode_bulan'];
    $tahun = $slip['periode_tahun'];

    // 2. KEMBALIKAN STATUS KASBON (JADI BELUM LUNAS)
    $sqlRollbackKasbon = "UPDATE kasbon 
                          SET status_pelunasan = 'Belum' 
                          WHERE id_karyawan = '$id_karyawan' 
                          AND MONTH(tanggal_kasbon) = '$bulan' 
                          AND YEAR(tanggal_kasbon) = '$tahun'
                          AND status_pelunasan = 'Lunas'";
    mysqli_query($koneksi, $sqlRollbackKasbon);

    // 3. HAPUS DATA PENARIKAN TABUNGAN (JIKA ADA PENCAIRAN RESIGN)
    $detail = json_decode($slip['json_detail_potongan'], true);
    $pencairan = isset($detail['pencairan_resign']) ? (float)$detail['pencairan_resign'] : 0;

    if ($pencairan > 0) {
        $tgl = $slip['tgl_generate'];
        $sqlHapusTarik = "DELETE FROM penarikan_tabungan 
                          WHERE id_karyawan = '$id_karyawan' 
                          AND tanggal_penarikan = '$tgl' 
                          AND nominal = '$pencairan'
                          AND keterangan LIKE '%Resign%'
                          LIMIT 1";
        mysqli_query($koneksi, $sqlHapusTarik);
    }

    // 4. HAPUS DATA CASH FLOW TERKAIT (PEMASUKAN & PENGELUARAN)
    // REVISI: Hilangkan filter 'AND jenis = Pemasukan' agar semua record slip ini bersih
    $tag = "[SLIP:#$id_slip]";
    $sqlDeleteCF = "DELETE FROM keuangan_management WHERE keterangan LIKE '%$tag%'";

    if (!mysqli_query($koneksi, $sqlDeleteCF)) {
        throw new Exception("Gagal membersihkan data Cash Flow terkait.");
    }

    // 5. HAPUS SLIP GAJI
    $sqlDelete = "DELETE FROM slip_gaji WHERE id_slip = '$id_slip'";
    if (!mysqli_query($koneksi, $sqlDelete)) {
        throw new Exception("Gagal menghapus slip: " . mysqli_error($koneksi));
    }

    mysqli_commit($koneksi);
    echo json_encode(['status' => 'success']);

} catch (Exception $e) {
    mysqli_rollback($koneksi);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>