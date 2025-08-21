<?php
session_start();
include '../config/config.php';
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Ambil data user berdasarkan email
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $koneksidb->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Jika email ditemukan
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['nama'],
                'role' => $user['role']
            ];

            $_SESSION['login_success'] = "Selamat datang, " . $user['nama'] . "!";

            if ($user['role'] == 'admin') {
                header("Location: " . base_url('dashboard/admin/'));
                exit;
            } else if ($user['role'] == 'user') {
                header("Location: " . base_url('dashboard/user/'));
                exit;
            } else {
                echo "<script>alert('Role tidak dikenali!'); 
                window.location.href = '../login/login.php';</script>";
            }
        } else {
            // Password salah
            $_SESSION['login_error'] = 'Email atau password salah!';
            header("Location: ../login/login.php");
            exit;
        }
    } else {
        // Email tidak ditemukan
        $_SESSION['login_error'] = 'Email atau password salah!';
        header("Location: ../login/login.php");
        exit;
    }
}
?>
