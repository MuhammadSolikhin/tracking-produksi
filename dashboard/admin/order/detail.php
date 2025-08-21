<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_GET['id'] ?? null;

// Ambil data order
$stmt = $koneksidb->prepare("SELECT o.*, u.nama AS nama_user FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "<script>alert('Order tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

// Ambil data desain
$design = null;
$q = $koneksidb->prepare("SELECT * FROM order_designs WHERE order_id = ?");
$q->bind_param("i", $order_id);
$q->execute();
$design = $q->get_result()->fetch_assoc();

// Ambil komentar
$komentar_stmt = $koneksidb->prepare("
    SELECT k.*, u.nama AS nama_user 
    FROM order_comments k 
    JOIN users u ON k.user_id = u.id 
    WHERE k.order_id = ? 
    ORDER BY k.created_at ASC
");
$komentar_stmt->bind_param("i", $order_id);
$komentar_stmt->execute();
$komentar_result = $komentar_stmt->get_result();

$page_title = 'Detail Order Admin # ' . $order['id'];
$content = base_path('dashboard/admin/order/detail_content.php');
include base_path('layout/main.php');
