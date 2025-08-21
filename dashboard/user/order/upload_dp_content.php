<div class="card mt-4">
    <div class="card-header">
        <h5>Upload Bukti DP - Order #<?= $order['id'] ?></h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="metode" class="form-control" required>
                    <option value="transfer">Transfer Bank</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>
            <div class="form-group mt-3">
                <label>Upload Bukti Transfer (JPG, PNG, PDF)</label>
                <input type="file" name="bukti" class="form-control" required accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button type="submit" class="btn btn-primary mt-3">
                <i class="fas fa-upload"></i> Kirim Bukti DP
            </button>
        </form>
    </div>
</div>
