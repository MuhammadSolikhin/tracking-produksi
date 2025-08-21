<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

// Cek apakah request adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect atau tampilkan error jika bukan POST
    header("Location: index.php");
    exit;
}

// Ambil semua data dari form
$order_id = $_POST['order_id'];
$metode_pengiriman = $_POST['metode_pengiriman'];
// Alamat diisi hanya jika metode 'kirim', jika tidak maka NULL
$alamat_pengiriman = ($metode_pengiriman === 'kirim') ? $_POST['alamat_pengiriman'] : NULL;
$user_id = $_SESSION['user']['id'];

// --- VALIDASI INPUT ---
if (empty($metode_pengiriman) || ($metode_pengiriman === 'kirim' && empty($alamat_pengiriman))) {
    echo "<script>alert('Harap pilih metode pengiriman dan isi alamat jika diperlukan.'); window.history.back();</script>";
    exit;
}

if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] != UPLOAD_ERR_OK) {
    echo "<script>alert('Harap upload bukti pembayaran.'); window.history.back();</script>";
    exit;
}


// --- VALIDASI ORDER ---
// Cek apakah order milik user dan statusnya benar
$cek = $koneksidb->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND status = 'menunggu_pelunasan'");
$cek->bind_param("ii", $order_id, $user_id);
$cek->execute();
$order = $cek->get_result()->fetch_assoc();

if (!$order) {
    echo "<script>alert('Order tidak valid atau sudah dibayar.'); window.location.href='index.php';</script>";
    exit;
}
$cek->close();


// --- PROSES FILE UPLOAD ---
$target_dir = "../../../uploads/pembayaran/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$filename = time() . '_' . basename($_FILES['bukti']['name']);
$target_file = $target_dir . $filename;

if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target_file)) {
    // --- PROSES DATABASE DENGAN TRANSAKSI ---
    // Memulai transaksi
    $koneksidb->begin_transaction();

    try {
        // 1. Simpan bukti pembayaran ke tabel 'payments'
        $stmt_payment = $koneksidb->prepare("INSERT INTO payments (order_id, jenis, metode, bukti_transfer, verified) VALUES (?, 'pelunasan', 'manual', ?, 0)");
        $stmt_payment->bind_param("is", $order_id, $filename);
        $stmt_payment->execute();
        $stmt_payment->close();

        // 2. Update metode dan alamat pengiriman di tabel 'orders'
        $stmt_order = $koneksidb->prepare("UPDATE orders SET metode_pengiriman = ?, alamat_pengiriman = ? WHERE id = ?");
        $stmt_order->bind_param("ssi", $metode_pengiriman, $alamat_pengiriman, $order_id);
        $stmt_order->execute();
        $stmt_order->close();

        // Jika semua query berhasil, commit transaksi
        $koneksidb->commit();

        echo "<script>alert('Bukti pelunasan berhasil dikirim. Menunggu verifikasi admin.'); window.location.href='detail.php?id=$order_id';</script>";
        exit;

    } catch (mysqli_sql_exception $exception) {
        // Jika terjadi error pada salah satu query, rollback semua perubahan
        $koneksidb->rollback();
        
        // Hapus file yang sudah terupload jika database gagal
        if (file_exists($target_file)) {
            unlink($target_file);
        }

        // Tampilkan pesan error
        // error_log("Database error: " . $exception->getMessage()); // Opsional: log error untuk developer
        echo "<script>alert('Terjadi kesalahan pada database. Silakan coba lagi.'); window.history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('Gagal mengupload bukti pelunasan.'); window.history.back();</script>";
    exit;
}
?>