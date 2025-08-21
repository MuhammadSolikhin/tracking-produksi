<?php
$designs_stmt = $koneksidb->prepare("
    SELECT * FROM order_designs 
    WHERE order_id = ? 
    ORDER BY created_at ASC
");
$designs_stmt->bind_param("i", $order_id);
$designs_stmt->execute();
$designs_result = $designs_stmt->get_result();
?>

<?php if ($designs_result->num_rows > 0): ?>
    <div class="timeline mt-4">
        <?php
        $lastDate = null;
        while ($design = $designs_result->fetch_assoc()):
            $tanggal = date('d M Y', strtotime($design['created_at']));
            $jam = date('H:i', strtotime($design['created_at']));
            if ($lastDate !== $tanggal):
                ?>
                <div class="time-label">
                    <span class="bg-info"><?= $tanggal ?></span>
                </div>
                <?php $lastDate = $tanggal; endif; ?>

            <div>
                <i class="fas fa-paint-brush bg-primary"></i>
                <div class="timeline-item">
                    <span class="time"><i class="fas fa-clock"></i> <?= $jam ?></span>
                    <h3 class="timeline-header">
                        <?= $design['approved_by_user'] ? 'Desain Disetujui' : 'Desain / Revisi Admin' ?>
                    </h3>
                    <div class="timeline-body">
                        <p><strong>Deskripsi:</strong> <?= nl2br(htmlspecialchars($design['deskripsi'])) ?></p>
                        <img src="<?= base_url('uploads/rancangan/' . $design['file_desain_admin']) ?>"
                            class="img-fluid rounded mb-3" style="max-height:300px">

                        <hr>
                        <strong>Komentar:</strong>
                        <div class="bg-light p-2 rounded" style="max-height:200px; overflow-y:auto">
                            <?php
                            $komentar_stmt = $koneksidb->prepare("
                                SELECT k.*, u.nama AS nama_user 
                                FROM order_comments k 
                                JOIN users u ON u.id = k.user_id 
                                WHERE k.design_id = ? 
                                ORDER BY k.created_at ASC
                            ");
                            $komentar_stmt->bind_param("i", $design['id']);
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

                        <!-- Form komentar -->
                        <form method="POST" action="simpan_komentar.php" class="mt-2">
                            <div class="input-group">
                                <input type="hidden" name="order_id" value="<?= $order_id ?>">
                                <input type="hidden" name="design_id" value="<?= $design['id'] ?>">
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
    <div class="card mt-4">
        <div class="card-header bg-warning text-white">
            <i class="fas fa-upload"></i> Upload Desain Revisi
        </div>
        <div class="card-body">
            <form method="POST" action="upload_revisi.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="file_desain" class="form-label">Pilih File Desain</label>
                    <input type="file" name="file_desain" class="form-control" accept="image/*" required>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Revisi</label>
                    <textarea name="deskripsi" class="form-control" rows="2" required></textarea>
                </div>
                <input type="hidden" name="order_id" value="<?= $order_id ?>">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-upload"></i> Kirim Revisi Desain
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>