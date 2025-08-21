<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Order</h3>
        <div class="card-tools">
            <a href="<?= base_url('dashboard/user/order/index.php') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Ukuran</label>
                <input type="text" name="ukuran" value="<?= htmlspecialchars($order['ukuran']) ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Bahan</label>
                <input type="text" name="bahan" value="<?= htmlspecialchars($order['bahan']) ?>" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($order['deskripsi']) ?></textarea>
            </div>
            <div class="form-group">
                <label>File Desain (biarkan kosong jika tidak diubah)</label><br>
                <small class="text-muted">File saat ini: <?= $order['file_desain'] ?></small>
                <input type="file" name="file_desain" class="form-control-file mt-2" accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
