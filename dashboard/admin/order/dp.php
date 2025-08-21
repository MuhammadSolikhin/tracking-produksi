<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$page_title = 'Verifikasi DP';
$breadcrumbs = [
    ['title' => 'Dashboard', 'link' => base_url('dashboard/admin')],
    ['title' => 'Verifikasi DP']
];

$sql = "
    SELECT o.id AS order_id, o.ukuran, o.bahan, o.deskripsi, o.created_at, u.nama AS nama_user, 
           p.id AS payment_id, p.metode, p.bukti_transfer, p.verified
    FROM orders o
    JOIN users u ON o.user_id = u.id
    JOIN payments p ON p.order_id = o.id AND p.jenis = 'dp'
    WHERE o.status = 'menunggu_dp'
    ORDER BY o.created_at DESC
";

$payments = mysqli_query($koneksidb, $sql);
$content = base_path('dashboard/admin/order/dp_content.php');
include base_path('layout/main.php');
