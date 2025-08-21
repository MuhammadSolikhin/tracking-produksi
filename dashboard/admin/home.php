<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3><?= $stats_orders['total_pesanan'] ?? 0 ?></h3>
                    <p>Total Pesanan Diterima</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <a href="<?= base_url('dashboard/admin/order/index.php') ?>" class="small-box-footer">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $stats_orders['butuh_tindakan'] ?? 0 ?></h3>
                    <p>Pesanan Butuh Tindakan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <a href="<?= base_url('dashboard/admin/order/index.php') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $stats_orders['pesanan_produksi'] ?? 0 ?></h3>
                    <p>Sedang Dalam Produksi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-industry"></i>
                </div>
                <a href="<?= base_url('dashboard/admin/order/index.php?status=produksi') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3><?= $stats_users['total_user'] ?? 0 ?></h3>
                    <p>Total Pengguna</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="<?= base_url('dashboard/admin/user/index.php') ?>" class="small-box-footer">Kelola User <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-0">
                    <h3 class="card-title"><i class="fas fa-tasks"></i> Daftar Tugas: Pesanan Butuh Tindakan</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-striped table-valign-middle">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Nama User</th>
                                <th>Tanggal Masuk</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($actionable_orders->num_rows > 0) : ?>
                                <?php while ($order = $actionable_orders->fetch_assoc()) : ?>
                                    <tr>
                                        <td>#<?= $order['id'] ?></td>
                                        <td><?= htmlspecialchars($order['nama_user']) ?></td>
                                        <td><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
                                        <td>
                                            <span class="badge bg-warning"><?= strtoupper(str_replace('_', ' ', $order['status'])) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $action_text = '';
                                            $action_link = '';
                                            switch ($order['status']) {
                                                case 'menunggu_review':
                                                    $action_text = 'Review Order';
                                                    $action_link = base_url('dashboard/admin/order/review.php?id=' . $order['id']);
                                                    break;
                                                case 'menunggu_dp':
                                                    $action_text = 'Verifikasi DP';
                                                    $action_link = base_url('dashboard/admin/order/index.php?status=menunggu_dp');
                                                    break;
                                                case 'menunggu_pelunasan':
                                                    $action_text = 'Verifikasi Pelunasan';
                                                    $action_link = base_url('dashboard/admin/order/index.php?status=menunggu_pelunasan');
                                                    break;
                                            }
                                            ?>
                                            <a href="<?= $action_link ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-arrow-right"></i> <?= $action_text ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-check-circle fa-2x text-success"></i><br>
                                        Tidak ada pesanan yang memerlukan tindakan saat ini. Kerja bagus!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>