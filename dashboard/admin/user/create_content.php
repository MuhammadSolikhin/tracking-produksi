<?php
include '../../../config/koneksi.php';
cek_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksidb, "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')");

    if ($query) {
        header('Location: ' . base_url('dashboard/admin/user/index.php?success=simpan'));
        exit();
    } else {
        echo "Gagal menambahkan user.";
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
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>