<?php
$statuses = [
    'menunggu_review' => 'Menunggu Review',
    'menunggu_konfirmasi_desain' => 'Menunggu Konfirmasi Desain',
    'menunggu_dp' => 'Menunggu DP',
    'produksi' => 'Produksi',
    'menunggu_pelunasan' => 'Menunggu Pelunasan',
    'selesai' => 'Selesai'
];

function getBuktiDP($order_id, $db)
{
    $q = $db->prepare("SELECT bukti_transfer FROM payments WHERE order_id = ? AND jenis = 'dp' ORDER BY id DESC LIMIT 1");
    $q->bind_param("i", $order_id);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();
    return $res['bukti_transfer'] ?? '';
}

function getBuktiPelunasan($order_id, $db)
{
    $q = $db->prepare("SELECT bukti_transfer FROM payments WHERE order_id = ? AND jenis = 'pelunasan' ORDER BY id DESC LIMIT 1");
    $q->bind_param("i", $order_id);
    $q->execute();
    $res = $q->get_result()->fetch_assoc();
    return $res['bukti_transfer'] ?? '';
}


?>

<div class="container mt-4">
    <!-- Filter status -->
    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <select name="status" class="form-control select2bs4" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= $key ?>" <?= ($status_filter == $key ? 'selected' : '') ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </form>

    <!-- Tabel order -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama User</th>
                <th>Ukuran</th>
                <th>Bahan</th>
                <th>Deskripsi</th>
                <th>File Desain</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            while ($row = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_user']) ?></td>
                    <td><?= htmlspecialchars($row['ukuran']) ?></td>
                    <td><?= htmlspecialchars($row['bahan']) ?></td>
                    <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                    <td>
                        <a href="<?= base_url('uploads/desain/' . $row['file_desain']) ?>" target="_blank">Lihat</a>
                    </td>
                    <td>
                        <span class="badge
                            <?php
                            switch ($row['status']) {
                                case 'menunggu_review':
                                    echo 'bg-warning';
                                    break;
                                case 'menunggu_konfirmasi_desain':
                                    echo 'bg-info';
                                    break;
                                case 'menunggu_dp':
                                    echo 'bg-primary';
                                    break;
                                case 'produksi':
                                    echo 'bg-success';
                                    break;
                                case 'menunggu_pelunasan':
                                    echo 'bg-secondary';
                                    break;
                                case 'selesai':
                                    echo 'bg-dark';
                                    break;
                                default:
                                    echo 'bg-light text-dark';
                                    break;
                            }
                            ?>">
                            <?= strtoupper(str_replace('_', ' ', $row['status'])) ?>
                        </span>
                    </td>
                    <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                    <td>
                        <?php if ($row['status'] == 'menunggu_review'): ?>
                            <a href="review.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Review
                            </a>
                        <?php elseif ($row['status'] == 'produksi'): ?>
                            <a href="produksi.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-stream"></i> Timeline Produksi
                            </a>

                        <?php elseif ($row['status'] == 'menunggu_dp'): ?>
                            <button type="button" class="btn btn-sm btn-primary btn-verifikasi-dp"
                                data-order-id="<?= $row['id'] ?>" data-order-nama="<?= $row['ukuran'] ?> - <?= $row['bahan'] ?>"
                                data-user="<?= $row['nama_user'] ?>"
                                data-bukti="<?= base_url('uploads/pembayaran/' . getBuktiDP($row['id'], $koneksidb)) ?>">
                                <i class="fas fa-edit"></i> Verifikasi DP
                            </button>
                        <?php elseif ($row['status'] == 'menunggu_pelunasan'): ?>
                            <button type="button" class="btn btn-sm btn-primary btn-verifikasi-pelunasan"
                                data-order-id="<?= $row['id'] ?>" data-order-nama="<?= $row['ukuran'] ?> - <?= $row['bahan'] ?>"
                                data-user="<?= $row['nama_user'] ?>"
                                data-bukti="<?= base_url('uploads/pembayaran/' . getBuktiPelunasan($row['id'], $koneksidb)) ?>"
                                data-metode-pengiriman="<?= $row['metode_pengiriman'] ?>"
                                data-alamat-pengiriman="<?= htmlspecialchars($row['alamat_pengiriman']) ?>">
                                <i class="fas fa-edit"></i> Verifikasi Pelunasan
                            </button>
                        <?php else: ?>
                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Modal Verifikasi DP -->
    <div class="modal fade" id="modalVerifikasiDP" tabindex="-1" role="dialog" aria-labelledby="modalDPLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalDPLabel">Verifikasi Pembayaran DP</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>Order:</strong> <span id="dpOrderNama"></span></p>
                    <p><strong>User:</strong> <span id="dpUser"></span></p>
                    <p><strong>Bukti Transfer:</strong></p>
                    <img id="dpBuktiGambar" src="" alt="Bukti Transfer" class="img-fluid rounded shadow">
                </div>
                <div class="modal-footer">
                    <form method="POST" action="verifikasi_dp.php" class="d-inline">
                        <input type="hidden" name="order_id" id="inputOrderId">
                        <input type="hidden" name="verifikasi" value="ya">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Verifikasi
                        </button>
                    </form>
                    <form method="POST" action="verifikasi_dp.php" class="d-inline">
                        <input type="hidden" name="order_id" id="inputOrderIdTolak">
                        <input type="hidden" name="verifikasi" value="tidak">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Verifikasi Pelunasan -->
    <div class="modal fade" id="modalVerifikasiPelunasan" tabindex="-1" role="dialog"
        aria-labelledby="modalPelunasanLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form method="POST" action="verifikasi_pelunasan.php" class="modal-content" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalPelunasanLabel">Verifikasi Pelunasan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p><strong>Order:</strong> <span id="pelunasanOrderNama"></span></p>
                    <p><strong>User:</strong> <span id="pelunasanUser"></span></p>
                    <p><strong>Bukti Transfer Pelunasan:</strong></p>
                    <img id="pelunasanBuktiGambar" src="" alt="Bukti Transfer" class="img-fluid rounded shadow mb-3">
                    <input type="hidden" name="order_id" id="inputPelunasanOrderId">

                    <div id="infoPengirimanAdmin" style="display: none;">
                        <hr>
                        <h5>Detail Pengiriman</h5>
                        <div class="alert alert-info">
                            <strong>Metode:</strong> Dikirim<br>
                            <strong>Alamat Kirim:</strong>
                            <p id="alamatKirimAdmin" class="mb-0"></p>
                        </div>
                        <div class="form-group">
                            <label for="bukti_pengiriman">Upload Bukti Pengiriman (Resi/Foto)</label>
                            <input type="file" name="bukti_pengiriman" id="bukti_pengiriman" class="form-control"
                                accept="image/*,.pdf">
                            <small class="form-text text-muted">Upload bukti bahwa barang telah dikirim.</small>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" id="btnSubmitVerifikasi" class="btn btn-success">
                        <i class="fas fa-check"></i> Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>


</div>

<script>
    $(document).ready(function () {
        $('.select2bs4').select2({ theme: 'bootstrap4', width: '100%' });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof $ !== 'undefined') {
            $('.btn-verifikasi-dp').on('click', function () {
                let orderId = $(this).data('order-id');
                let orderNama = $(this).data('order-nama');
                let user = $(this).data('user');
                let bukti = $(this).data('bukti');

                $('#inputOrderId').val(orderId);
                $('#inputOrderIdTolak').val(orderId);
                $('#dpOrderNama').text(orderNama);
                $('#dpUser').text(user);
                $('#dpBuktiGambar').attr('src', bukti);

                $('#modalVerifikasiDP').modal('show');
            });
        } else {
            console.error("jQuery tidak tersedia.");
        }

        const btns = document.querySelectorAll('.btn-verifikasi-pelunasan');
        btns.forEach(btn => {
            btn.addEventListener('click', function () {
                // Ambil semua data dari tombol
                const orderId = this.dataset.orderId;
                const orderNama = this.dataset.orderNama;
                const user = this.dataset.user;
                const bukti = this.dataset.bukti;
                const metode = this.dataset.metodePengiriman;
                const alamat = this.dataset.alamatPengiriman;

                // Isi data umum
                document.getElementById('pelunasanOrderNama').innerText = orderNama;
                document.getElementById('pelunasanUser').innerText = user;
                document.getElementById('pelunasanBuktiGambar').src = bukti;
                document.getElementById('inputPelunasanOrderId').value = orderId;

                // Ambil elemen dinamis
                const infoPengirimanDiv = document.getElementById('infoPengirimanAdmin');
                const alamatSpan = document.getElementById('alamatKirimAdmin');
                const buktiPengirimanInput = document.getElementById('bukti_pengiriman');
                const submitBtn = document.getElementById('btnSubmitVerifikasi');

                // Logika Kondisional
                if (metode === 'kirim') {
                    infoPengirimanDiv.style.display = 'block'; // Tampilkan bagian pengiriman
                    alamatSpan.innerText = alamat;
                    buktiPengirimanInput.required = true; // Wajibkan upload bukti kirim
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Verifikasi & Kirim Pesanan';
                } else { // Untuk 'ambil' atau jika metode kosong
                    infoPengirimanDiv.style.display = 'none'; // Sembunyikan
                    buktiPengirimanInput.required = false; // Tidak wajib
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Verifikasi & Tandai Selesai';
                }

                // Tampilkan modal
                const modalEl = document.getElementById('modalVerifikasiPelunasan');
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            });
        });

    });
</script>