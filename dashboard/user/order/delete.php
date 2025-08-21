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

// Ambil data
$stmt = $koneksidb->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order || $order['status'] !== 'menunggu_review') {
    $_SESSION['error'] = "Pesanan tidak ditemukan atau tidak bisa dihapus.";
    header("Location: index.php");
    exit;
}

// Hapus file desain
@unlink("../../../uploads/desain/" . $order['file_desain']);

// Hapus dari DB
$delete = $koneksidb->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
$delete->bind_param("ii", $order_id, $user_id);
$delete->execute();

header("Location: index.php?success=delete");
exit;
