<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start();

header('Content-Type: application/json');

try {
    include '../../../config/database.php';
    if (!$koneksi) throw new Exception("Koneksi database gagal");

    // QUERY UTAMA
    // REVISI: Hapus filter status_karyawan='Aktif' agar yang Resign tetap muncul
    $sql = "SELECT 
                mk.id_karyawan,
                mk.nama_panggung as nama_karyawan,
                mk.jabatan,
                mk.status_karyawan,  -- Tambahkan status
                
                -- Total Masuk (Dari Laporan Harian)
                (SELECT IFNULL(SUM(potongan_simpanan_wajib), 0) 
                 FROM laporan_harian 
                 WHERE id_karyawan = mk.id_karyawan) as total_masuk,
                 
                -- Total Keluar (Dari Penarikan)
                (SELECT IFNULL(SUM(nominal), 0) 
                 FROM penarikan_tabungan 
                 WHERE id_karyawan = mk.id_karyawan) as total_keluar

            FROM master_karyawan mk
            WHERE mk.jabatan = 'Staff' -- Hanya Staff (Aktif & Resign masuk)
            ORDER BY mk.status_karyawan ASC, mk.nama_panggung ASC";

    $query = mysqli_query($koneksi, $sql);
    if (!$query) throw new Exception("Query Error: " . mysqli_error($koneksi));

    $data = [];
    while ($row = mysqli_fetch_assoc($query)) {
        // Hitung Saldo
        $saldo = (float)$row['total_masuk'] - (float)$row['total_keluar'];
        
        $data[] = [
            'id_karyawan' => $row['id_karyawan'],
            'nama_karyawan' => $row['nama_karyawan'],
            'jabatan' => $row['jabatan'],
            'status' => $row['status_karyawan'], // Kirim status ke frontend
            'total_masuk' => (float)$row['total_masuk'],
            'total_keluar' => (float)$row['total_keluar'],
            'saldo_tabungan' => $saldo
        ];
    }

    ob_end_clean();
    echo json_encode(['status' => 'success', 'data' => $data]);

} catch (Exception $e) {
    ob_end_clean();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>