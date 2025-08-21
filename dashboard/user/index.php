<?php
include '../../config/config.php';
include '../../config/koneksi.php'; 
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: " . base_url('login/login.php'));
    exit;
}

$user_id = $_SESSION['user']['id'];
$nama_user = $_SESSION['user']['name'];

$query_stats = "
    SELECT
        COUNT(*) AS total_pesanan,
        SUM(CASE WHEN status = 'produksi' THEN 1 ELSE 0 END) AS pesanan_aktif,
        SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) AS pesanan_selesai,
        SUM(CASE WHEN status IN ('menunggu_konfirmasi_desain', 'menunggu_dp', 'menunggu_pelunasan', 'dikirim') THEN 1 ELSE 0 END) AS butuh_tindakan
    FROM orders
    WHERE user_id = ?
";
$stmt_stats = $koneksidb->prepare($query_stats);
$stmt_stats->bind_param("i", $user_id);
$stmt_stats->execute();
$stats = $stmt_stats->get_result()->fetch_assoc();

// 2. Ambil 5 Pesanan Terakhir
$stmt_recent = $koneksidb->prepare("SELECT id, ukuran, bahan, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt_recent->bind_param("i", $user_id);
$stmt_recent->execute();
$recent_orders = $stmt_recent->get_result();


$page_title = 'Dashboard';
$breadcrumbs = [
    ['title' => 'Home', 'link' => '#'],
    ['title' => 'Dashboard']
];
$content = base_path('dashboard/user/home.php');
include base_path('layout/main.php');
?>

<?php if (isset($_SESSION['login_success'])) : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Login Berhasil',
            text: '<?= $_SESSION['login_success'] ?>',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
    <?php unset($_SESSION['login_success']); ?>
<?php endif; ?>