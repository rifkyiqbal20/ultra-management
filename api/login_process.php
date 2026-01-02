<?php

// 2. Panggil koneksi database
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 3. Tangkap data dari form
    $username = $_POST['username'];
    $password_input = md5($_POST['password']); // Langsung di-hash ke MD5

    // 4. Gunakan Prepared Statement (Lebih aman dari mysqli_query biasa)
    $stmt = $koneksi->prepare("
        SELECT users.*, master_karyawan.nama_panggung 
        FROM users 
        LEFT JOIN master_karyawan ON users.id_karyawan = master_karyawan.id_karyawan
        WHERE users.username = ? AND users.password = ? AND users.status_aktif = 1
    ");
    
    // "ss" artinya dua data string (username & password)
    $stmt->bind_param("ss", $username, $password_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();

        // 5. Keamanan Sesi
        session_regenerate_id(true);

        // 6. Simpan data ke Session
        $_SESSION['id_user']      = $data['id_user'];
        $_SESSION['level']        = $data['level'];
        $_SESSION['id_karyawan']  = $data['id_karyawan'];
        $_SESSION['nama_karyawan'] = !empty($data['nama_panggung']) ? $data['nama_panggung'] : $data['username'];

        // 7. Redirect berdasarkan Role
        if ($data['level'] == 'Admin' || $data['level'] == 'Owner') {
            header("Location: " . $base_url . "/admin/dashboard");
        } else {
            header("Location: " . $base_url . "/karyawan/dashboard");
        }
        exit;

    } else {
        // Gagal login (Username/Password salah atau User non-aktif)
        header("Location: " . $base_url . "/?pesan=gagal");
        exit;
    }
} else {
    // Jika coba akses file langsung tanpa form login
    header("Location: " . $base_url);
    exit;
}
?>