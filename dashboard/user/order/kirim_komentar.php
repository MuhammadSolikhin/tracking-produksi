<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();
$is_admin = ($_SESSION['user']['role'] === 'admin') ? 1 : 0;
$order_id = $_POST['order_id'];
$tahapan_id = $_POST['tahapan_id'];
$komentar = $_POST['komentar'];
$user_id = $_SESSION['user']['id'];

$stmt = $koneksidb->prepare("
    INSERT INTO komentar (tahapan_id, user_id, komentar, created_at, is_seen_admin)
    VALUES (?, ?, ?, NOW(), ?)
");
$stmt->bind_param("iisi", $tahapan_id, $user_id, $komentar, $is_admin);
$stmt->execute();

header("Location: timeline.php?id=$order_id");
exit;
