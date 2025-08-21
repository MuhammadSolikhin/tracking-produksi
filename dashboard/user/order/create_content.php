<?php
include '../../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user']['id'];
    $ukuran = $_POST['ukuran'];
    $bahan = $_POST['bahan'];
    $deskripsi = $_POST['deskripsi'];

    // File upload
    $target_dir = "../../../uploads/desain/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $filename = time() . '_' . basename($_FILES["file_desain"]["name"]);
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES["file_desain"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO orders (user_id, ukuran, bahan, deskripsi, file_desain, status)
                VALUES (?, ?, ?, ?, ?, 'menunggu_review')";
        $stmt = $koneksidb->prepare($sql);
        $stmt->bind_param("issss", $user_id, $ukuran, $bahan, $deskripsi, $filename);

        if ($stmt->execute()) {
            header("Location: index.php?success=simpan");
            exit;
        } else {
            echo "<script>
                Swal.fire('Gagal!', 'Gagal menyimpan data!', 'error');
            </script>";
        }
    } else {
        echo "<script>
            Swal.fire('Upload Gagal!', 'File desain tidak dapat diunggah.', 'error');
        </script>";
    }
}
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Isikan Data Order</h3>
        <div class="card-tools">
            <a href="<?= base_url('dashboard/user/order/index.php') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="ukuran">Ukuran</label>
                <input type="text" name="ukuran" id="ukuran" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="bahan">Bahan</label>
                <input type="text" name="bahan" id="bahan" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label for="file_desain">Upload Desain</label>
                <input type="file" name="file_desain" id="file_desain" class="form-control-file" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Kirim Order
            </button>
        </form>
    </div>
</div>
