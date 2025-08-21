<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$page_title = 'Manajemen Order';
$breadcrumbs = [
    ['title' => 'Dashboard', 'link' => base_url('dashboard/admin')],
    ['title' => 'Semua Order']
];

$status_filter = $_GET['status'] ?? '';
$sql = "SELECT o.*, u.nama as nama_user, o.metode_pengiriman, o.alamat_pengiriman 
        FROM orders o 
        JOIN users u ON o.user_id = u.id";

if ($status_filter) {
    $sql .= " WHERE o.status = ?";
    $stmt = $koneksidb->prepare($sql);
    $stmt->bind_param("s", $status_filter);
} else {
    $sql .= " ORDER BY o.created_at DESC";
    $stmt = $koneksidb->prepare($sql);
}

$stmt->execute();
$orders = $stmt->get_result();

$content = base_path('dashboard/admin/order/home.php');
include base_path('layout/main.php');
?>

<?php if (isset($_GET['success']) && $_GET['success'] == 'reviewed'): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Design Berhasil Dikirim.',
            icon: 'success',
            confirmButtonText: 'Oke'
        })
    </script>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] == 'dp'): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'Pembayaran DP Berhasil Diverifikasi.',
            icon: 'success',
            confirmButtonText: 'Oke'
        })
    </script>
<?php endif; ?>