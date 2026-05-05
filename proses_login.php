<?php
session_start();
include 'config/koneksi.php';

if (isset($_POST["login"])) {
    // 1. Sanitasi Input: Mencegah karakter aneh masuk ke query
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];

    // 2. Prepared Statements: mencegah SQL Injection
    $stmt = $conn->prepare("SELECT id_user, username, password, nama_lengkap, role, status_aktif FROM tb_user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
        // 3. Verifikasi Password[cite: 1]
        if (password_verify($password, $data['password'])) {
            
            // 4. Cek Status Akun[cite: 1]
            if ($data['status_aktif'] == 1) {
                
                // Regenerate ID untuk mencegah Session Fixation
                session_regenerate_id(true);

                // Simpan session[cite: 1, 2]
                $_SESSION['id_user']      = $data['id_user'];
                $_SESSION['username']     = $data['username'];
                $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
                $_SESSION['role']         = $data['role'];
                $_SESSION['status']       = 'login';
                
                header("Location: index.php?pesan=login_berhasil");
                exit;
            } else {
                header("Location: login.php?pesan=akun_nonaktif");
                exit;
            }
        } else {
            header("Location: login.php?pesan=password_salah");
            exit;
        }
    } else {
        header("Location: login.php?pesan=gagal");
        exit;
    }
    $stmt->close();
} 
?>