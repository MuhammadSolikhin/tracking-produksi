<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $stmt = $koneksidb->prepare("UPDATE orders SET status = 'menunggu_pelunasan' WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    header("Location: index.php?success=selesai");
}
