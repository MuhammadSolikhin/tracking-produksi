<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_GET['id'] ?? null;

$query = $koneksidb->prepare("SELECT * FROM orders WHERE id = ?");
$query->bind_param("i", $order_id);
$query->execute();
$order = $query->get_result()->fetch_assoc();

if (!$order || $order['status'] !== 'menunggu_review') {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deskripsi = $_POST['deskripsi'];

    $target_dir = "../../../uploads/rancangan/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES["file_rancangan"]["name"]);
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES["file_rancangan"]["tmp_name"], $target_file)) {
        // Simpan rancangan awal
        $stmt = $koneksidb->prepare("INSERT INTO order_designs (order_id, file_desain_admin, deskripsi) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $order_id, $filename, $deskripsi);
        $stmt->execute();

        // Update status order
        $update = $koneksidb->prepare("UPDATE orders SET status = 'menunggu_konfirmasi_desain' WHERE id = ?");
        $update->bind_param("i", $order_id);
        $update->execute();

        header("Location: index.php?success=reviewed");
        exit;
    }
}

$content = base_path('dashboard/admin/order/review_content.php');
include base_path('layout/main.php');