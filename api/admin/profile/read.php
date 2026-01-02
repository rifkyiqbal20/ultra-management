<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);
ob_start();

header('Content-Type: application/json');

try {
    include '../../../config/database.php';

    // Ambil username dari session
    if (!isset($_SESSION['id_karyawan'])) {
        throw new Exception("Sesi login berakhir. Silakan login kembali.");
    }
    $username = $_SESSION['id_karyawan'];

    // Query Gabungan (Users + Karyawan + Pribadi)
    // Gunakan LEFT JOIN agar jika data karyawan belum lengkap, user tetap bisa login/lihat profil
    $sql = "SELECT 
                u.id_user,
                u.username,
                u.level,
                u.id_karyawan,
                mk.nama_panggung,
                mk.jabatan,
                mk.tanggal_bergabung,
                mk.status_karyawan,
                mk.nik,
                mp.nama_lengkap_ktp,
                mp.alamat_ktp,
                mp.domisili,
                mp.file_foto
            FROM users u
            LEFT JOIN master_karyawan mk ON u.id_karyawan = mk.id_karyawan
            LEFT JOIN master_pribadi mp ON mk.nik = mp.nik
            WHERE u.username = '$username'";

    $query = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        throw new Exception("Data user tidak ditemukan.");
    }

    // Format Tanggal
    if (!empty($data['tanggal_bergabung'])) {
        $tgl = new DateTime($data['tanggal_bergabung']);
        $data['tanggal_bergabung_fmt'] = $tgl->format('d F Y');
    } else {
        $data['tanggal_bergabung_fmt'] = '-';
    }

    // Inisial Nama (untuk Avatar jika tidak ada foto)
    $nama = $data['nama_panggung'] ?: $data['username'];
    $words = explode(" ", $nama);
    $initials = "";
    foreach ($words as $w) {
        $initials .= substr($w, 0, 1);
    }
    $data['initials'] = strtoupper(substr($initials, 0, 2));

    ob_end_clean();
    echo json_encode(['status' => 'success', 'data' => $data]);

} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>