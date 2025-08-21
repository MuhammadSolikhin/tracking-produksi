<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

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
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "<script>alert('Order tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

// Ambil desain admin jika ada
$design = null;
if ($order['status'] === 'menunggu_konfirmasi_desain') {
    $q = $koneksidb->prepare("SELECT * FROM order_designs WHERE order_id = ? ORDER BY created_at ASC");
    $q->bind_param("i", $order_id);
    $q->execute();
    $designs = $q->get_result();

}

$page_title = 'Detail Order # ' . $order['id'];
$breadcrumbs = [
    ['title' => 'Home', 'link' => base_url('dashboard/user')],
    ['title' => 'order Management', 'link' => base_url('dashboard/user/order/index.php')],
    ['title' => 'Order Detail']
];

$content = base_path('dashboard/user/order/detail_content.php');
include base_path('layout/main.php');
?>