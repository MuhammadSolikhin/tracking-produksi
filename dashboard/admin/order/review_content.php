<div class="card mt-4">
    <div class="card-header">
        <h5>Upload Rancangan Awal</h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Deskripsi Rancangan</label>
                <textarea name="deskripsi" class="form-control" required></textarea>
            </div>
            <div class="form-group mt-3">
                <label>Upload File Rancangan Awal</label>
                <input type="file" name="file_rancangan" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <button type="submit" class="btn btn-success mt-3">
                <i class="fas fa-paper-plane"></i> Kirim ke User
            </button>
        </form>
    </div>
</div>
