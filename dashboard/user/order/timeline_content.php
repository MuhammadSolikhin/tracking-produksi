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

// Ambil komentar per tahapan
$komentar_stmt = $koneksidb->prepare("
    SELECT k.*, u.nama AS nama_user 
    FROM komentar k
    JOIN users u ON k.user_id = u.id
    WHERE k.tahapan_id = ?
    ORDER BY k.created_at ASC
");
?>
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">Timeline Produksi Anda - Order #<?= $order_id ?></h5>
    </div>
    <div class="card-body">
        <?php if ($tahapan->num_rows > 0): ?>
            <div class="timeline">
                <?php
                $lastDate = null;
                while ($row = $tahapan->fetch_assoc()):
                    $date = date('d M Y', strtotime($row['created_at']));
                    $time = date('H:i', strtotime($row['created_at']));
                    $tahapan_id = $row['tahapan_id'];

                    if ($lastDate !== $date):
                        ?>
                        <div class="time-label"><span class="bg-info"><?= $date ?></span></div>
                        <?php $lastDate = $date; endif; ?>
                    <div>
                        <i class="fas fa-cogs bg-primary"></i>
                        <div class="timeline-item">
                            <span class="time"><i class="fas fa-clock"></i> <?= $time ?></span>
                            <h3 class="timeline-header">
                                <?= htmlspecialchars($row['nama_tahap']) ?> (Tahap <?= $row['urutan'] ?>)
                            </h3>
                            <div class="timeline-body">
                                <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                                <img src="<?= base_url('uploads/produksi/' . $row['gambar']) ?>" class="img-fluid rounded mb-3"
                                    style="max-height:200px">
                                <hr>
                                <strong>Komentar:</strong>
                                <div class="bg-light p-2 rounded" style="max-height:200px; overflow-y:auto">
                                    <?php
                                    $komentar_stmt->bind_param("i", $tahapan_id);
                                    $komentar_stmt->execute();
                                    $komentar_result = $komentar_stmt->get_result();
                                    if ($komentar_result->num_rows > 0):
                                        while ($k = $komentar_result->fetch_assoc()):
                                            ?>
                                            <p class="mb-1">
                                                <strong><?= htmlspecialchars($k['nama_user']) ?>:</strong>
                                                <?= htmlspecialchars($k['komentar']) ?><br>
                                                <small class="text-muted"><?= date('d-m-Y H:i', strtotime($k['created_at'])) ?></small>
                                            </p>
                                        <?php endwhile; else: ?>
                                        <p class="text-muted">Belum ada komentar.</p>
                                    <?php endif; ?>
                                </div>
                                <form method="POST" action="kirim_komentar.php" class="mt-2">
                                    <div class="input-group">
                                        <input type="hidden" name="order_id" value="<?= $order_id ?>">
                                        <input type="hidden" name="tahapan_id" value="<?= $tahapan_id ?>">
                                        <input type="text" name="komentar" class="form-control" placeholder="Tulis komentar..."
                                            required>
                                        <button class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <div><i class="fas fa-clock bg-gray"></i></div>
            </div>
        <?php else: ?>
            <p class="text-muted">Belum ada tahapan produksi untuk pesanan ini.</p>
        <?php endif; ?>
    </div>
</div>