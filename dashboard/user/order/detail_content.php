<div class="container mt-4">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Pesanan #<?= $order['id'] ?></h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Ukuran:</strong><br> <?= htmlspecialchars($order['ukuran']) ?></p>
                    <p><strong>Bahan:</strong><br> <?= htmlspecialchars($order['bahan']) ?></p>
                    <p><strong>Deskripsi:</strong><br> <?= nl2br(htmlspecialchars($order['deskripsi'])) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Status:</strong><br>
                        <span class="badge badge-info" style="font-size: 1rem;">
                            <?= strtoupper(str_replace('_', ' ', $order['status'])) ?>
                        </span>
                    </p>

                    <?php if (!empty($order['metode_pengiriman'])): ?>
                        <hr>
                        <h5>Info Pengambilan/Pengiriman</h5>
                        <p><strong>Metode:</strong><br>
                            <?php if ($order['metode_pengiriman'] == 'kirim'): ?>
                                <i class="fas fa-truck"></i> Dikirim ke Alamat
                            <?php else: ?>
                                <i class="fas fa-store"></i> Diambil di Workshop
                            <?php endif; ?>
                        </p>

                        <?php if ($order['metode_pengiriman'] == 'kirim' && !empty($order['alamat_pengiriman'])): ?>
                            <p><strong>Alamat Pengiriman:</strong><br>
                                <?= nl2br(htmlspecialchars($order['alamat_pengiriman'])) ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($order['metode_pengiriman'] == 'kirim' && !empty($order['bukti_pengiriman'])): ?>
                            <p><strong>Bukti Pengiriman dari Admin:</strong><br>
                                <a href="<?= base_url('uploads/pengiriman/' . $order['bukti_pengiriman']) ?>" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-receipt"></i> Lihat Bukti Kirim
                                </a>
                            </p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($designs) && $designs->num_rows > 0): ?>
        <div class="timeline mt-4">

            <?php while ($design = $designs->fetch_assoc()): ?>
                <?php
                $tanggal = date('d M Y', strtotime($design['created_at']));
                $jam = date('H:i', strtotime($design['created_at']));
                ?>
                <div class="time-label">
                    <span class="bg-info"><?= $tanggal ?></span>
                </div>

                <div>
                    <i class="fas fa-paint-brush bg-primary"></i>
                    <div class="timeline-item">
                        <span class="time"><i class="fas fa-clock"></i> <?= $jam ?></span>
                        <h3 class="timeline-header">Desain Dikirim oleh Admin</h3>

                        <div class="timeline-body">
                            <p><strong>Deskripsi:</strong> <?= nl2br(htmlspecialchars($design['deskripsi'])) ?></p>
                            <img src="<?= base_url('uploads/rancangan/' . $design['file_desain_admin']) ?>"
                                class="img-fluid rounded mb-3" style="max-height:300px">

                            <hr>
                            <strong>Komentar:</strong>
                            <div class="bg-light p-2 rounded mb-2" style="max-height:200px; overflow-y:auto">
                                <?php
                                $komentar_stmt = $koneksidb->prepare("
                                        SELECT k.*, u.nama AS nama_user 
                                        FROM order_comments k 
                                        JOIN users u ON k.user_id = u.id 
                                        WHERE k.design_id = ? 
                                        ORDER BY k.created_at ASC
                                    ");
                                $komentar_stmt->bind_param("i", $design['id']);
                                $komentar_stmt->execute();
                                $komentar_result = $komentar_stmt->get_result();

                                if ($komentar_result->num_rows > 0):
                                    while ($k = $komentar_result->fetch_assoc()): ?>
                                        <p class="mb-1">
                                            <strong><?= htmlspecialchars($k['nama_user']) ?>:</strong>
                                            <?= htmlspecialchars($k['komentar']) ?><br>
                                            <small class="text-muted"><?= date('d-m-Y H:i', strtotime($k['created_at'])) ?></small>
                                        </p>
                                    <?php endwhile;
                                else: ?>
                                    <p class="text-muted">Belum ada komentar.</p>
                                <?php endif; ?>
                            </div>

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

        <form action="konfirmasi_desain.php" method="POST" class="mt-3">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-check-circle"></i> Setujui Desain & Lanjut DP
            </button>
        </form>
    <?php endif; ?>
</div>