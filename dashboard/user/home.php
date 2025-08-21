<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Selamat Datang, <?= htmlspecialchars($nama_user) ?>!</h4>
                    <p class="card-text">Selamat datang di dashboard pelacakan produksi Anda. Di sini Anda dapat memantau status pesanan Anda dengan mudah.</p>
                    <a href="<?= base_url('dashboard/user/order/create.php') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Buat Order Baru
                    </a>
                    <a href="<?= base_url('dashboard/user/order/index.php') ?>" class="btn btn-secondary">
                        <i class="fas fa-history"></i> Lihat Semua Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $stats['total_pesanan'] ?? 0 ?></h3>
                    <p>Total Pesanan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <a href="<?= base_url('dashboard/user/order/index.php') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $stats['pesanan_aktif'] ?? 0 ?></h3>
                    <p>Dalam Produksi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-sync-alt fa-spin"></i>
                </div>
                <a href="<?= base_url('dashboard/user/order/index.php?status=produksi') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $stats['butuh_tindakan'] ?? 0 ?></h3>
                    <p>Menunggu Tindakan Anda</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <a href="<?= base_url('dashboard/user/order/index.php') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3><?= $stats['pesanan_selesai'] ?? 0 ?></h3>
                    <p>Pesanan Selesai</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="<?= base_url('dashboard/user/order/index.php?status=selesai') ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-receipt"></i> 5 Pesanan Terakhir Anda</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Detail Pesanan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_orders->num_rows > 0) : ?>
                                <?php while ($order = $recent_orders->fetch_assoc()) : ?>
                                    <tr>
                                        <td>#<?= $order['id'] ?></td>
                                        <td><?= htmlspecialchars($order['ukuran']) ?> - <?= htmlspecialchars($order['bahan']) ?></td>
                                        <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= strtoupper(str_replace('_', ' ', $order['status'])) ?></span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('dashboard/user/order/detail.php?id=' . $order['id']) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" class="text-center">Anda belum memiliki pesanan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>