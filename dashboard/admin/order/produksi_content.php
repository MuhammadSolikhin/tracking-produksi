<?php
// Ambil timeline
$tahapan_q = $koneksidb->prepare("
    SELECT t.id AS tahapan_id, t.nama_tahap, t.urutan, t.created_at, p.gambar, p.deskripsi
    FROM produksi_tahapan t
    JOIN produksi_progress p ON p.tahapan_id = t.id
    WHERE t.order_id = ?
    ORDER BY t.urutan ASC
");
$tahapan_q->bind_param("i", $order_id);
$tahapan_q->execute();
$tahapan = $tahapan_q->get_result();

?>
<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <?php if ($total > 0): ?>
            <form action="selesaikan_order.php" method="POST" class="mb-0">
                <input type="hidden" name="order_id" value="<?= $order_id ?>">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-check-circle"></i> Tandai Order Selesai
                </button>
            </form>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if ($tahapan->num_rows > 0): ?>
            <div class="timeline">

                <?php
                $lastDate = null;
                while ($row = $tahapan->fetch_assoc()):
                    $date = date('d M Y', strtotime($row['created_at']));
                    $time = date('H:i', strtotime($row['created_at']));
                    if ($lastDate !== $date):
                        ?>
                        <!-- timeline label -->
                        <div class="time-label">
                            <span class="bg-info"><?= $date ?></span>
                        </div>
                        <?php
                        $lastDate = $date;
                    endif;

                    $komentar_q = $koneksidb->prepare("
                        SELECT k.*, u.nama, u.role
                        FROM komentar k
                        JOIN users u ON k.user_id = u.id
                        WHERE k.tahapan_id = ?
                        ORDER BY k.created_at ASC
                    ");
                    $komentar_q->bind_param("i", $row['tahapan_id']);
                    $komentar_q->execute();
                    $komentar = $komentar_q->get_result();
                    ?>

                    <!-- timeline item -->
                    <div>
                        <i class="fas fa-cogs bg-primary"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="fas fa-clock"></i> <?= $time ?></span>
                            <h3 class="timeline-header">
                                <strong><?= htmlspecialchars($row['nama_tahap']) ?></strong> (Tahap <?= $row['urutan'] ?>)
                            </h3>

                            <div class="timeline-body">
                                <?= nl2br(htmlspecialchars($row['deskripsi'])) ?><br>
                                <img src="<?= base_url('uploads/produksi/' . $row['gambar']) ?>" class="img-fluid mt-2 rounded"
                                    style="max-height:200px">
                                <hr>
                                <div class="mt-3">
                                    <h6>Komentar:</h6>
                                    <?php while ($k = $komentar->fetch_assoc()): ?>
                                        <div class="border rounded p-2 mb-2 bg-light">
                                            <small
                                                class="text-muted"><?= date('d M Y H:i', strtotime($k['created_at'])) ?></small><br>
                                            <strong><?= htmlspecialchars($k['nama']) ?><?= $k['role'] === 'admin' ? ' (Admin)' : '' ?></strong><br>
                                            <?= nl2br(htmlspecialchars($k['komentar'])) ?>
                                        </div>
                                    <?php endwhile; ?>
                                </div>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <form method="POST" action="kirim_komentar.php" class="mt-2">
                                        <div class="form-group">
                                            <textarea name="komentar" rows="2" class="form-control" required
                                                placeholder="Tulis komentar..."></textarea>
                                            <input type="hidden" name="tahapan_id" value="<?= $row['tahapan_id'] ?>">
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-secondary mt-1">
                                            <i class="fas fa-comment"></i> Kirim
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

                <!-- END timeline item -->
                <div>
                    <i class="fas fa-clock bg-gray"></i>
                </div>
            </div>
        <?php else: ?>
            <p class="text-muted">Belum ada tahap produksi.</p>
        <?php endif; ?>
    </div>
</div>


<!-- Form tambah tahap -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Tambah Tahap Produksi</h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Tahap</label>
                <input type="text" name="nama_tahap" class="form-control" required
                    placeholder="Contoh: Pemotongan, Sablon, Finishing">
            </div>
            <div class="form-group mt-3">
                <label>Deskripsi Tahap</label>
                <textarea name="deskripsi" rows="4" class="form-control" required></textarea>
            </div>
            <div class="form-group mt-3">
                <label>Upload Gambar Progress</label>
                <input type="file" name="gambar" class="form-control" required accept=".jpg,.jpeg,.png">
            </div>
            <button type="submit" class="btn btn-success mt-3">
                <i class="fas fa-plus-circle"></i> Tambah Tahap
            </button>
        </form>
    </div>
</div>