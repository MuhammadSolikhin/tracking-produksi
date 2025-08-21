<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_POST['order_id'];
$design_id = $_POST['design_id']; // Tambahkan di form komentar
$komentar = trim($_POST['komentar']);
$user_id = $_SESSION['user']['id'] ?? $_SESSION['user']['id'];

if ($komentar !== '') {
    $stmt = $koneksidb->prepare("
    INSERT INTO order_comments (order_id, design_id, user_id, komentar, created_at) 
    VALUES (?, ?, ?, ?, NOW())
");
    $stmt->bind_param("iiis", $order_id, $design_id, $user_id, $komentar);
    $stmt->execute();
}

header("Location: detail.php?id=" . $order_id);
exit;
