<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_GET['id'];
$page_title = "Produksi Order #$order_id";
$breadcrumbs = [
    ['title' => 'Dashboard', 'link' => base_url('dashboard/admin')],
    ['title' => 'Manajemen Order', 'link' => base_url('dashboard/admin/order/index.php')],
    ['title' => 'Produksi']
];

// Ambil data order
$order_stmt = $koneksidb->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order = $order_stmt->get_result()->fetch_assoc();

if (!$order || $order['status'] !== 'produksi') {
    echo "<script>alert('Order tidak dalam tahap produksi.'); window.location.href='index.php';</script>";
    exit;
}

// Tambah tahapan jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tahap = $_POST['nama_tahap'];
    $deskripsi = $_POST['deskripsi'];

    // Upload gambar progress
    $target_dir = "../../../uploads/produksi/";
    if (!is_dir($target_dir))
        mkdir($target_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES['gambar']['name']);
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
        // Ambil urutan terakhir
        $urutan_stmt = $koneksidb->prepare("SELECT COALESCE(MAX(urutan), 0) + 1 AS next_urutan FROM produksi_tahapan WHERE order_id = ?");
        $urutan_stmt->bind_param("i", $order_id);
        $urutan_stmt->execute();
        $urutan_result = $urutan_stmt->get_result()->fetch_assoc();
        $urutan_baru = $urutan_result['next_urutan'] ?? 1;

        // Insert ke produksi_tahapan
        $stmt = $koneksidb->prepare("INSERT INTO produksi_tahapan (order_id, nama_tahap, urutan) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $order_id, $nama_tahap, $urutan_baru);
        $stmt->execute();
        $tahapan_id = $koneksidb->insert_id;


        // Simpan ke produksi_progress
        $stmt2 = $koneksidb->prepare("INSERT INTO produksi_progress (tahapan_id, gambar, deskripsi) VALUES (?, ?, ?)");
        $stmt2->bind_param("iss", $tahapan_id, $filename, $deskripsi);
        $stmt2->execute();

        header("Location: produksi.php?id=$order_id");
        exit;
    }
}

// Cek jumlah tahapan
$cek = $koneksidb->prepare("SELECT COUNT(*) AS total FROM produksi_tahapan WHERE order_id = ?");
$cek->bind_param("i", $order_id);
$cek->execute();
$total = $cek->get_result()->fetch_assoc()['total'];

$content = base_path('dashboard/admin/order/produksi_content.php');
include base_path('layout/main.php');
?>

