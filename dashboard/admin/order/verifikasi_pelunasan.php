<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

// Pastikan hanya admin yang bisa akses
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Akses ditolak.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];

    if (empty($order_id)) {
        header("Location: index.php?error=order_id_kosong");
        exit;
    }

    // Ambil detail order dari DB untuk memastikan metode pengiriman
    $stmt = $koneksidb->prepare("SELECT metode_pengiriman FROM orders WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$order) {
        header("Location: index.php?error=order_tidak_ditemukan");
        exit;
    }

    $metode_pengiriman = $order['metode_pengiriman'];

    // Mulai transaksi
    $koneksidb->begin_transaction();

    try {
        // Langkah 1: Selalu verifikasi pembayaran di tabel 'payments'
        $stmt_pay = $koneksidb->prepare("UPDATE payments SET verified = 1 WHERE order_id = ? AND jenis = 'pelunasan'");
        $stmt_pay->bind_param("i", $order_id);
        $stmt_pay->execute();
        $stmt_pay->close();

        // Langkah 2: Update status di tabel 'orders' berdasarkan metode
        if ($metode_pengiriman === 'kirim') {
            // Jika dikirim, proses upload bukti pengiriman
            if (isset($_FILES['bukti_pengiriman']) && $_FILES['bukti_pengiriman']['error'] === UPLOAD_ERR_OK) {
                $target_dir = "../../../uploads/pengiriman/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $filename = time() . '_' . basename($_FILES['bukti_pengiriman']['name']);
                $target_file = $target_dir . $filename;

                if (move_uploaded_file($_FILES['bukti_pengiriman']['tmp_name'], $target_file)) {
                    // Update status menjadi 'dikirim' dan simpan nama file bukti
                    $stmt_order = $koneksidb->prepare("UPDATE orders SET status = 'dikirim', bukti_pengiriman = ? WHERE id = ?");
                    $stmt_order->bind_param("si", $filename, $order_id);
                    $stmt_order->execute();
                    $stmt_order->close();
                } else {
                    throw new Exception("Gagal mengupload bukti pengiriman.");
                }
            } else {
                throw new Exception("Bukti pengiriman wajib diupload.");
            }
        } else { // Jika metode 'ambil' atau lainnya
            // Langsung update status menjadi 'selesai'
            $stmt_order = $koneksidb->prepare("UPDATE orders SET status = 'selesai' WHERE id = ?");
            $stmt_order->bind_param("i", $order_id);
            $stmt_order->execute();
            $stmt_order->close();
        }

        // Jika semua berhasil, commit transaksi
        $koneksidb->commit();
        header("Location: index.php?verifikasi=berhasil");
        exit;

    } catch (Exception $e) {
        // Jika ada error, rollback semua perubahan
        $koneksidb->rollback();
        // Redirect dengan pesan error
        header("Location: index.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}
?>