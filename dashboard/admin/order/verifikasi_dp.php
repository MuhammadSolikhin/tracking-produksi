<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $verifikasi = $_POST['verifikasi']; // ya / tidak

    if ($verifikasi === 'ya') {
        // Verifikasi DP
        $stmt1 = $koneksidb->prepare("UPDATE payments SET verified = 1 WHERE order_id = ? AND jenis = 'dp'");
        $stmt1->bind_param("i", $order_id);
        $stmt1->execute();

        $stmt2 = $koneksidb->prepare("UPDATE orders SET status = 'produksi' WHERE id = ?");
        $stmt2->bind_param("i", $order_id);
        $stmt2->execute();
    } else {
        // Tolak pembayaran → bisa reset status atau ditangani khusus
        $stmt2 = $koneksidb->prepare("DELETE FROM payments WHERE order_id = ? AND jenis = 'dp'");
        $stmt2->bind_param("i", $order_id);
        $stmt2->execute();

        $stmt3 = $koneksidb->prepare("UPDATE orders SET status = 'menunggu_dp' WHERE id = ?");
        $stmt3->bind_param("i", $order_id);
        $stmt3->execute();
    }

    header("Location: index.php?success=dp");
    exit;
}
