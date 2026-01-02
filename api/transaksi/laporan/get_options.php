<?php
header('Content-Type: application/json');
include '../../../config/database.php';

// 1. KARYAWAN AKTIF (Untuk Input Laporan Harian & Filter Dashboard Umum)
$sqlAktif = "SELECT id_karyawan, nama_panggung 
             FROM master_karyawan 
             WHERE status_karyawan='Aktif' 
             ORDER BY nama_panggung ASC";
$qAktif = mysqli_query($koneksi, $sqlAktif);
$list_aktif = [];
while ($row = mysqli_fetch_assoc($qAktif)) { $list_aktif[] = $row; }

// 2. KARYAWAN SLIP GAJI (Aktif & Resign - Untuk Generate Slip & Filter History)
$sqlSlip = "SELECT id_karyawan, nama_panggung, status_karyawan, jabatan 
            FROM master_karyawan 
            WHERE jabatan = 'Staff' -- Ambil semua staff baik Aktif/Resign
            ORDER BY status_karyawan ASC, nama_panggung ASC";
$qSlip = mysqli_query($koneksi, $sqlSlip);
$list_slip = [];
while ($row = mysqli_fetch_assoc($qSlip)) {
    // Beri tanda visual jika resign
    if($row['status_karyawan'] == 'Resign') {
        $row['nama_panggung'] .= " (Resign)";
    }
    $list_slip[] = $row;
}

// 3. KARYAWAN BULK (Data Lengkap untuk Validasi Tanggal di Laporan Harian)
$sqlBulk = "SELECT 
                mk.id_karyawan, mk.nama_panggung, mk.id_outlet, mo.nama_outlet,
                mk.tanggal_bergabung, mk.tanggal_resign, mk.status_karyawan
            FROM master_karyawan mk
            LEFT JOIN master_outlet mo ON mk.id_outlet = mo.id_outlet
            WHERE mk.jabatan='Staff'
            ORDER BY mk.nama_panggung ASC";
$qBulk = mysqli_query($koneksi, $sqlBulk);
$list_bulk = [];
while ($row = mysqli_fetch_assoc($qBulk)) { $list_bulk[] = $row; }

// 4. Outlet
$qOutlet = mysqli_query($koneksi, "SELECT id_outlet, nama_outlet FROM master_outlet WHERE status='Aktif' ORDER BY nama_outlet ASC");
$outlet = [];
while ($row = mysqli_fetch_assoc($qOutlet)) { $outlet[] = $row; }

// 5. User Admin
$qUser = mysqli_query($koneksi, "SELECT username, level FROM users WHERE status_aktif=1 AND level='Admin' ORDER BY username ASC");
$users = [];
while ($row = mysqli_fetch_assoc($qUser)) { $users[] = $row; }

echo json_encode([
    'karyawan_aktif' => $list_aktif, // Pakai ini di Laporan Harian
    'karyawan_slip'  => $list_slip,  // Pakai ini di Slip Gaji
    'karyawan_bulk'  => $list_bulk,  // Pakai ini di Modal Bulk Laporan
    'outlet'         => $outlet,
    'users_pj'       => $users,
    'current_user'   => ['username' => $_SESSION['id_karyawan'] ?? 'Guest', 'level' => $_SESSION['level'] ?? 'Karyawan']
]);
?>