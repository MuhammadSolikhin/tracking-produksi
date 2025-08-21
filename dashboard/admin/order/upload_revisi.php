<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$order_id = $_POST['order_id'];
$deskripsi = trim($_POST['deskripsi']);
$file = $_FILES['file_desain'];

// Lokasi simpan
$upload_dir = '../../../uploads/rancangan/';
$nama_file = time() . '_' . basename($file['name']);
$target_path = $upload_dir . $nama_file;

if (move_uploaded_file($file['tmp_name'], $target_path)) {
    // Insert revisi baru (tidak overwrite)
    $stmt = $koneksidb->prepare("
        INSERT INTO order_designs (order_id, file_desain_admin, deskripsi, approved_by_user) 
        VALUES (?, ?, ?, 0)
    ");
    $stmt->bind_param("iss", $order_id, $nama_file, $deskripsi);
    $stmt->execute();
}

header("Location: detail.php?id=" . $order_id);
exit;
