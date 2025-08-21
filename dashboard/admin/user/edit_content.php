<?php
include '../../../config/koneksi.php';
cek_admin();

$id = $_GET['id'];
$result = mysqli_query($koneksidb, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "User tidak ditemukan.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksidb, "UPDATE users SET email = '$email', name='$name', password='$password' WHERE id=$id");

    if ($query) {
        header('Location: ' . base_url('dashboard/admin/user/index.php?success=update'));
        exit();
    } else {
        echo "Gagal mengupdate user.";
    }
}
?>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Isikan Data User</h3>
        <div class="card-tools">
            <a href="<?= base_url('dashboard/admin/user/index.php') ?>" class="btn btn-primary">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= $user['email']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nama User</label>
                <input type="text" name="name" class="form-control" value="<?= $user['name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" value="<?= $user['password']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>