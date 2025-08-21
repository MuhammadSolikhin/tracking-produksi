<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

// Validasi order milik user
$q = $koneksidb->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$q->bind_param("ii", $order_id, $user_id);
$q->execute();
$order = $q->get_result()->fetch_assoc();

if (!$order) {
    echo "<script>alert('Order tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

$page_title = "Timeline Produksi - Order #$order_id";
$breadcrumbs = [
    ['title' => 'Dashboard', 'link' => base_url('dashboard/user')],
    ['title' => 'Pesanan Saya', 'link' => base_url('dashboard/user/order/index.php')],
    ['title' => 'Timeline Produksi']
];

$content = base_path('dashboard/user/order/timeline_content.php');
include base_path('layout/main.php');
?>
