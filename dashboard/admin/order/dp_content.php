<div class="container mt-4">
    <h4>Daftar Pembayaran DP yang Perlu Diverifikasi</h4>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama User</th>
                <th>Order</th>
                <th>Metode</th>
                <th>Bukti</th>
                <th>Status</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($payments)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_user'] ?></td>
                    <td><?= $row['ukuran'] ?> / <?= $row['bahan'] ?><br><small><?= $row['deskripsi'] ?></small></td>
                    <td><?= strtoupper($row['metode']) ?></td>
                    <td>
                        <a href="<?= base_url('uploads/pembayaran/' . $row['bukti_transfer']) ?>" target="_blank" class="btn btn-sm btn-info">
                            Lihat Bukti
                        </a>
                    </td>
                    <td>
                        <?php if ($row['verified']): ?>
                            <span class="badge bg-success">Terverifikasi</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Belum Diverifikasi</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$row['verified']): ?>
                            <form action="verifikasi_dp.php" method="POST" onsubmit="return confirm('Verifikasi pembayaran ini?')">
                                <input type="hidden" name="payment_id" value="<?= $row['payment_id'] ?>">
                                <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-check"></i> Verifikasi
                                </button>
                            </form>
                        <?php else: ?>
                            <i class="text-muted">Selesai</i>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
