<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

// Atur header untuk merespon sebagai JSON
header('Content-Type: application/json');

// Cek apakah user sudah login
if (!isset($_SESSION['user']['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Anda harus login terlebih dahulu.']);
    exit;
}

// Cek apakah request method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
    exit;
}

$user_id = $_SESSION['user']['id'];
$order_id = $_POST['order_id'];

if (empty($order_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Order ID tidak boleh kosong.']);
    exit;
}

$stmt = $koneksidb->prepare("UPDATE orders SET status = 'selesai' WHERE id = ? AND user_id = ? AND status = 'dikirim'");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

// Cek apakah ada baris yang terpengaruh (berhasil diupdate)
if ($stmt->affected_rows > 0) {
    echo json_encode(['status' => 'success', 'message' => 'Pesanan berhasil dikonfirmasi sebagai selesai.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal mengkonfirmasi pesanan. Mungkin pesanan tidak ditemukan atau statusnya bukan "Dikirim".']);
}

$stmt->close();
$koneksidb->close();
?>