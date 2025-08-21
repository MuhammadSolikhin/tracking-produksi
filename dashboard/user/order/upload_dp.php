<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

// Ambil data order
$q = $koneksidb->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$q->bind_param("ii", $order_id, $user_id);
$q->execute();
$order = $q->get_result()->fetch_assoc();

if (!$order || $order['status'] !== 'menunggu_dp') {
    echo "<script>alert('Data tidak valid'); window.location.href='index.php';</script>";
    exit;
}

// Proses jika submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $metode = $_POST['metode'];
    $target_dir = "../../../uploads/pembayaran/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $filename = time() . '_' . basename($_FILES['bukti']['name']);
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target_file)) {
        $stmt = $koneksidb->prepare("INSERT INTO payments (order_id, jenis, metode, bukti_transfer, verified) VALUES (?, 'dp', ?, ?, 0)");
        $stmt->bind_param("iss", $order_id, $metode, $filename);
        $stmt->execute();

        header("Location: detail.php?id=$order_id");
        exit;
    }
}

// Untuk tampilan
$page_title = 'Upload Bukti DP';
$breadcrumbs = [
    ['title' => 'Home', 'link' => base_url('dashboard/user')],
    ['title' => 'Pesanan Saya', 'link' => base_url('dashboard/user/order/index.php')],
    ['title' => 'Upload Bukti DP']
];
$content = base_path('dashboard/user/order/upload_dp_content.php');

include base_path('layout/main.php');
