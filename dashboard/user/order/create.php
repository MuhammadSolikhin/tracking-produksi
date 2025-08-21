<?php
include '../../../config/config.php';
$page_title = 'Tambah order';
$breadcrumbs = [
    ['title' => 'Home', 'link' => base_url('dashboard/user')],
    ['title' => 'order Management', 'link' => base_url('dashboard/user/order/index.php')],
    ['title' => 'Tambah Order']
];
$content = base_path('dashboard/user/order/create_content.php');
include base_path('layout/main.php');
?>
