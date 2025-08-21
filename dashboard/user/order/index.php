<?php
include '../../../config/config.php';
include '../../../config/koneksi.php';
session_start();

$page_title = 'Pesanan';
$breadcrumbs = [
    ['title' => 'Home', 'link' => base_url('dashboard/user')],
    ['title' => 'Pesanan Saya']
];

$content = base_path('dashboard/user/order/home.php');

include base_path('layout/main.php');

?>

<?php if (isset($_GET['success']) && $_GET['success'] == 'delete'): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'order berhasil dihapus.',
            icon: 'success',
            confirmButtonText: 'Oke'
        })
    </script>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] == 'simpan'): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'order berhasil ditambah.',
            icon: 'success',
            confirmButtonText: 'Oke'
        })
    </script>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] == 'update'): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: 'order berhasil diubah.',
            icon: 'success',
            confirmButtonText: 'Oke'
        })
    </script>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <script>
        Swal.fire({
            title: 'Error!',
            text: '<?php echo $_SESSION['error']; ?>',
            icon: 'error',
            confirmButtonText: 'Oke'
        })
    </script>
<?php endif; ?>

