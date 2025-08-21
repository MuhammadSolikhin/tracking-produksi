<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $user_id = $_SESSION['user']['id'];

    // Update status order
    $stmt = $koneksidb->prepare("UPDATE orders SET status = 'menunggu_dp' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();

    // Tandai desain sebagai approved
    $upd = $koneksidb->prepare("UPDATE order_designs SET approved_by_user = 1 WHERE order_id = ?");
    $upd->bind_param("i", $order_id);
    $upd->execute();

    header("Location: upload_dp.php?id=$order_id");
    exit;
}
