<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$tahapan_id = $_POST['tahapan_id'];
$user_id = $_SESSION['user']['id'];
$komentar = trim($_POST['komentar']);
$is_admin = $_SESSION['user']['role'] === 'admin' ? 1 : 0;

$stmt = $koneksidb->prepare("
    INSERT INTO komentar (tahapan_id, user_id, komentar, is_seen_admin)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("iisi", $tahapan_id, $user_id, $komentar, $is_admin);
$stmt->execute();

$order_id_q = $koneksidb->query("SELECT order_id FROM produksi_tahapan WHERE id = $tahapan_id");
$order_id = $order_id_q->fetch_assoc()['order_id'];

header("Location: produksi.php?id=$order_id");
