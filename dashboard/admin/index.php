<?php
include '../../config/config.php';
include '../../config/koneksi.php'; // Pastikan koneksi di-include di sini
session_start();

// Cek jika user belum login atau bukan admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: " . base_url('login/login.php'));
    exit;
}

// --- Menyiapkan Data untuk Dashboard Admin ---

// 1. Ambil Statistik Pesanan
$query_orders = "
    SELECT
        COUNT(*) AS total_pesanan,
        SUM(CASE WHEN status = 'produksi' THEN 1 ELSE 0 END) AS pesanan_produksi,
        SUM(CASE WHEN status IN ('menunggu_review', 'menunggu_dp', 'menunggu_pelunasan') THEN 1 ELSE 0 END) AS butuh_tindakan
    FROM orders
";
$stmt_orders = $koneksidb->prepare($query_orders);
$stmt_orders->execute();
$stats_orders = $stmt_orders->get_result()->fetch_assoc();

// 2. Ambil Statistik User
$stmt_users = $koneksidb->prepare("SELECT COUNT(*) as total_user FROM users WHERE role = 'user'");
$stmt_users->execute();
$stats_users = $stmt_users->get_result()->fetch_assoc();


// 3. Ambil 10 Pesanan yang Butuh Tindakan (diurutkan dari yang paling lama)
$query_actionable = "
    SELECT o.id, o.status, o.created_at, u.nama as nama_user
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.status IN ('menunggu_review', 'menunggu_dp', 'menunggu_pelunasan')
    ORDER BY o.created_at ASC
    LIMIT 10
";
$stmt_actionable = $koneksidb->prepare($query_actionable);
$stmt_actionable->execute();
$actionable_orders = $stmt_actionable->get_result();


// --- Menampilkan Halaman ---
$page_title = 'Dashboard Admin';
$breadcrumbs = [
    ['title' => 'Home', 'link' => '#'],
    ['title' => 'Dashboard']
];
$content = base_path('dashboard/admin/home.php');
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