<?php
include 'config/database.php';

// 2. LOGIKA LOGIN & LOGOUT
// Gunakan strpos atau cek manual agar parameter seperti ?pesan=gagal tidak membatalkan include
$request_url = isset($_GET['url']) ? $_GET['url'] : '';

// Perbaikan: Cek apakah url mengandung kata 'login'
if ($request_url == 'login' || isset($_GET['pesan'])) {
    include 'page/login.php';
    exit;
}

// 3. KEAMANAN (Cek apakah user sudah login?)
if (empty($_SESSION['id_user'])) {
    // Jika belum login, arahkan ke login page
    // Gunakan header location agar URL bersih
    header("Location: " . $base_url . "/login");
    exit;
}

// 4. PARSING URL (Memecah alamat)
$url = rtrim($request_url, '/');
$url = explode('/', $url);

// 5. DEFAULT REDIRECT (Jika buka root folder)
if (empty($url[0])) {
    $role_redirect = strtolower($_SESSION['level']);
    
    // Mapping Role -> Folder
    if ($role_redirect == 'owner' || $role_redirect == 'super admin' || $role_redirect == 'admin') {
        $folder_tujuan = 'admin';
    } else {
        $folder_tujuan = 'karyawan'; // Default untuk Staff, Therapist, dll
    }
    
    header("Location: " . $base_url . "/" . $folder_tujuan . "/dashboard");
    exit;
}

// 6. TENTUKAN FOLDER & FILE
$folder_role = $url[0]; // admin atau staff
$halaman     = isset($url[1]) ? $url[1] : 'dashboard'; // dashboard (default)

// 7. VALIDASI HAK AKSES FOLDER
// Mencegah Staff mengakses folder Admin
$session_level = $_SESSION['level'];
$is_admin_access = ($session_level == 'Owner' || $session_level == 'Admin' || $session_level == 'Super Admin');

if ($folder_role == 'admin' && !$is_admin_access) {
    // Jika bukan admin tapi coba akses folder admin -> Tendang ke karyawan
    header("Location: " . $base_url . "/karyawan/dashboard");
    exit;
}
if ($folder_role == 'karyawan' && $is_admin_access) {
    // Opsional: Admin boleh akses staff? Biasanya admin diarahkan ke admin
    // Tapi kalau mau fleksibel, biarkan saja. 
    // Di sini kita arahkan admin tetap di admin biar tidak bingung.
    header("Location: " . $base_url . "/admin/dashboard");
    exit;
}

// 8. LOAD LAYOUT (DINAMIS)
// Pilih header/footer berdasarkan folder yang diakses
if ($folder_role == 'admin') {
    include 'page/layout/header_admin.php'; // Pastikan file ini ada (Rename dari header.php lama)
} else {
    // Jika folder staff, pakai layout staff (yang baru dibuat)
    // Jika file header_staff belum ada, sementara pakai header_admin dulu gak apa-apa untuk tes
    if (file_exists('page/layout/header_staff.php')) {
        include 'page/layout/header_staff.php';
    } else {
        include 'page/layout/header_admin.php'; 
    }
}

// 9. LOAD KONTEN UTAMA
$file_path = "page/$folder_role/$halaman.php";

if (file_exists($file_path)) {
    include $file_path;
} else {
    include "page/404.php";
}

// 10. LOAD FOOTER (DINAMIS)
if ($folder_role == 'admin') {
    include 'page/layout/footer_admin.php';
} else {
    if (file_exists('page/layout/footer_staff.php')) {
        include 'page/layout/footer_staff.php';
    } else {
        include 'page/layout/footer_admin.php';
    }
}
?>