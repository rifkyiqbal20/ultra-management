<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// 1. Ambil Data Session & Filter
$username   = $_SESSION['id_karyawan'] ?? '';
$level      = $_SESSION['level'] ?? '';
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date   = $_GET['end_date'] ?? date('Y-m-t');
$id_outlet  = $_GET['id_outlet'] ?? '';
$kota       = $_GET['kota'] ?? '';

// 2. Base Query
$sql = "SELECT 
            mo.id_outlet,
            mo.nama_outlet,
            mo.kota,
            COUNT(lh.id_laporan) as total_laporan,
            SUM(lh.jml_voucher) as total_voucher
        FROM master_outlet mo
        LEFT JOIN laporan_harian lh ON mo.id_outlet = lh.id_outlet 
            AND lh.tanggal_laporan BETWEEN '$start_date' AND '$end_date'";

// --- FILTER KEAMANAN DATA ---
// Jika bukan Owner/Super Admin, filter berdasarkan PJ atau Pembuat Data
if ($level !== 'Owner' && $level !== 'Super Admin') {
    // Kita tambahkan kondisi di JOIN atau WHERE
    // Karena kita ingin melihat 'Rekap Omset', logika yang paling masuk akal adalah:
    // Admin hanya melihat omset dari laporan yang DIA TANGANI.
    
    // Revisi JOIN condition agar hanya menghitung laporan milik user ini
    $sql = "SELECT 
                mo.id_outlet,
                mo.nama_outlet,
                mo.kota,
                COUNT(lh.id_laporan) as total_laporan,
                SUM(lh.jml_voucher) as total_voucher
            FROM master_outlet mo
            LEFT JOIN laporan_harian lh ON mo.id_outlet = lh.id_outlet 
                AND lh.tanggal_laporan BETWEEN '$start_date' AND '$end_date'
                AND (lh.penanggung_jawab = '$username' OR lh.dibuat_oleh = '$username')
            WHERE mo.status = 'Aktif'";
} else {
    // Jika Owner, tidak ada filter tambahan (lihat semua)
    $sql .= " WHERE mo.status = 'Aktif'";
}

// --- FILTER UI (KOTA & OUTLET) ---
if (!empty($id_outlet)) {
    $sql .= " AND mo.id_outlet = '$id_outlet'";
}
if (!empty($kota)) {
    $sql .= " AND mo.kota = '$kota'";
}

$sql .= " GROUP BY mo.id_outlet ORDER BY total_voucher DESC";

// 3. Eksekusi Query
$query = mysqli_query($koneksi, $sql);
$data = [];
$HARGA_VOUCHER = 225000; 

if (!$query) {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
    exit;
}

while ($row = mysqli_fetch_assoc($query)) {
    $voucher = (int)$row['total_voucher']; 
    $omset = $voucher * $HARGA_VOUCHER;
    $periodeDisplay = date('d M Y', strtotime($start_date)) . " - " . date('d M Y', strtotime($end_date));

    // Hanya tampilkan outlet yang ada transaksinya (opsional, jika mau lihat performa murni)
    // Atau biarkan semua outlet tampil (termasuk 0) agar admin tahu outlet mana yang kosong
    
    // Khusus Admin Biasa: Jika total voucher 0, mungkin lebih baik disembunyikan agar tidak penuh dengan outlet kosong
    if (($level !== 'Owner' && $level !== 'Super Admin') && $voucher == 0) {
        continue;
    }

    $data[] = [
        'id_outlet' => $row['id_outlet'],
        'nama_outlet' => $row['nama_outlet'],
        'kota' => $row['kota'],
        'total_voucher' => $voucher,
        'total_omset' => $omset,
        'periode' => $periodeDisplay
    ];
}

echo json_encode([
    'status' => 'success',
    'data' => $data,
    'meta' => [
        'user' => $username,
        'level' => $level
    ]
]);
?>