<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: " . base_url('login/login.php'));
    exit;
}

$order_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user']['id'];

// Ambil data order
$stmt = $koneksidb->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order || $order['status'] !== 'menunggu_review') {
    $_SESSION['login_error'] = "Pesanan tidak ditemukan atau tidak bisa diedit.";
    header("Location: index.php");
    exit;
}

// Jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ukuran = $_POST['ukuran'];
    $bahan = $_POST['bahan'];
    $deskripsi = $_POST['deskripsi'];

    // Upload baru jika ada file
    if (!empty($_FILES['file_desain']['name'])) {
        $target_dir = "../../../uploads/desain/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $filename = time() . '_' . basename($_FILES["file_desain"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["file_desain"]["tmp_name"], $target_file)) {
            // Hapus file lama
            @unlink($target_dir . $order['file_desain']);
        } else {
            $_SESSION['login_error'] = "Gagal mengunggah file baru.";
            header("Location: edit.php?id=" . $order_id);
            exit;
        }
    } else {
        $filename = $order['file_desain']; // tetap gunakan lama
    }

    // Update ke DB
    $update = $koneksidb->prepare("UPDATE orders SET ukuran=?, bahan=?, deskripsi=?, file_desain=? WHERE id=? AND user_id=?");
    $update->bind_param("ssssii", $ukuran, $bahan, $deskripsi, $filename, $order_id, $user_id);
    $update->execute();

    header("Location: index.php?success=update");
    exit;
}

// Layout
$page_title = 'Edit Order';
$breadcrumbs = [
    ['title' => 'Home', 'link' => base_url('dashboard/user')],
    ['title' => 'Pesanan Saya', 'link' => base_url('dashboard/user/order/index.php')],
    ['title' => 'Edit Order']
];
$content = base_path('dashboard/user/order/edit_content.php');
include base_path('layout/main.php');
