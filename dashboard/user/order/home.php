<?php
$user_id = $_SESSION['user']['id'];
$statuses = [
    'menunggu_review' => 'Menunggu Review',
    'menunggu_konfirmasi_desain' => 'Menunggu Konfirmasi Desain',
    'menunggu_dp' => 'Menunggu DP',
    'produksi' => 'Produksi',
    'menunggu_pelunasan' => 'Menunggu Pelunasan',
    'dikirim' => 'Dikirim',
    'selesai' => 'Selesai'
];
// Ambil status filter dari URL
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Query dengan filter jika ada
if (
    $status_filter && in_array($status_filter, [
        'menunggu_review',
        'menunggu_konfirmasi_desain',
        'menunggu_dp',
        'produksi',
        'menunggu_pelunasan',
        'selesai'
    ])
) {
    $stmt = $koneksidb->prepare("SELECT * FROM orders WHERE user_id = ? AND status = ? ORDER BY created_at DESC");
    $stmt->bind_param("is", $user_id, $status_filter);
} else {
    $stmt = $koneksidb->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="create.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Order
        </a>
        <form method="GET">
            <div class="row">
                <div class="col-12">
                    <select name="status" id="status_filter" class="form-control select2bs4"
                        onchange="this.form.submit()">
                        <option value="">-- Semua Status --</option>
                        <?php
                        foreach ($statuses as $key => $label):
                            $selected = ($status_filter === $key) ? 'selected' : '';
                            echo "<option value='$key' $selected>$label</option>";
                        endforeach;
                        ?>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Ukuran</th>
                <th>Bahan</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['ukuran']) ?></td>
                        <td><?= htmlspecialchars($row['bahan']) ?></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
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
                                    case 'dikirim':
                                        echo 'bg-info';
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
                            <!-- Tombol Lihat Detail -->
                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info" title="Detail Order">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if (in_array($row['status'], ['produksi', 'menunggu_pelunasan', 'selesai'])): ?>
                                <!-- Tombol timeline -->
                                <a href="timeline.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-secondary"
                                    title="Lihat Timeline Produksi">
                                    <i class="fas fa-stream"></i>Progress
                                </a>
                            <?php endif; ?>

                            <?php if ($row['status'] === 'menunggu_pelunasan'): ?>
                                <!-- Tombol Upload Pelunasan -->
                                <button type="button" class="btn btn-sm btn-success btn-upload-pelunasan"
                                    data-order-id="<?= $row['id'] ?>" data-toggle="modal" data-target="#modalUploadPelunasan">
                                    <i class="fas fa-upload"></i> Upload Pelunasan
                                </button>
                            <?php endif; ?>


                            <?php if ($row['status'] === 'dikirim'): ?>
                                <button type="button" class="btn btn-sm btn-primary btn-konfirmasi-terima"
                                    data-order-id="<?= $row['id'] ?>">
                                    <i class="fas fa-check-circle"></i> Konfirmasi Diterima
                                </button>
                            <?php endif; ?>

                            <?php if ($row['status'] === 'menunggu_review'): ?>
                                <!-- Tombol Edit -->
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Edit Order">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Tombol Hapus -->
                                <a href="javascript:void(0)" class="btn btn-sm btn-danger btn-hapus-order"
                                    data-id="<?= $row['id'] ?>" title="Hapus Order">
                                    <i class="fas fa-trash"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pesanan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <!-- Modal Upload Pelunasan -->
    <div class="modal fade" id="modalUploadPelunasan" tabindex="-1" role="dialog" aria-labelledby="uploadPelunasanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form action="upload_pelunasan.php" method="POST" enctype="multipart/form-data" class="modal-content">
                <input type="hidden" name="order_id" id="inputOrderIdPelunasan">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="uploadPelunasanLabel">Upload Bukti Pelunasan & Opsi Pengambilan</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Upload Bukti Transfer (.jpg/.png)</label>
                        <input type="file" name="bukti" class="form-control" required accept=".jpg,.jpeg,.png">
                    </div>
                    <hr>
                    <div class="form-group">
                        <label for="metode_pengiriman">Opsi Pengambilan Produk</label>
                        <select name="metode_pengiriman" id="metode_pengiriman" class="form-control" required>
                            <option value="" disabled selected>-- Pilih Metode --</option>
                            <option value="kirim">Dikirim</option>
                            <option value="ambil">Diambil di Workshop</option>
                        </select>
                    </div>

                    <div id="kolom_alamat_pengiriman" class="form-group" style="display: none;">
                        <label for="alamat_pengiriman">Alamat Pengiriman Lengkap</label>
                        <textarea name="alamat_pengiriman" id="alamat_pengiriman" class="form-control" rows="3"
                            placeholder="Contoh: Jl. Merdeka No. 10, RT 01/RW 02, Kel. Suka Maju, Kec. Jaya, Kota Bahagia, 12345"></textarea>
                    </div>

                    <div id="info_alamat_workshop" class="alert alert-info" style="display: none;">
                        <strong>Alamat Pengambilan:</strong><br>
                        Silakan ambil pesanan Anda di alamat berikut:<br>
                        jl hj gadung 1 no 12
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    $(document).ready(function () {
        $('.select2bs4').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: '-- Semua Status --',
            allowClear: true
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-hapus-order');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const orderId = this.dataset.id;

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Order ini akan dihapus permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "delete.php?id=" + orderId;
                    }
                });
            });
        });

        const uploadButtons = document.querySelectorAll('.btn-upload-pelunasan');

        uploadButtons.forEach(button => {
            button.addEventListener('click', function () {
                const orderId = this.dataset.orderId;
                const inputOrderId = document.getElementById('inputOrderIdPelunasan');
                if (inputOrderId) {
                    inputOrderId.value = orderId;
                }

                // Tampilkan modal (Bootstrap 4)
                const modalEl = document.getElementById('modalUploadPelunasan');
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            });
        });

        const metodePengirimanSelect = document.getElementById('metode_pengiriman');
        const kolomAlamat = document.getElementById('kolom_alamat_pengiriman');
        const inputAlamat = document.getElementById('alamat_pengiriman');
        const infoWorkshop = document.getElementById('info_alamat_workshop');

        metodePengirimanSelect.addEventListener('change', function () {
            if (this.value === 'kirim') {
                // Tampilkan kolom alamat dan buat menjadi required
                kolomAlamat.style.display = 'block';
                inputAlamat.required = true;
                // Sembunyikan info workshop
                infoWorkshop.style.display = 'none';
            } else if (this.value === 'ambil') {
                // Sembunyikan kolom alamat dan hapus atribut required
                kolomAlamat.style.display = 'none';
                inputAlamat.required = false;
                // Tampilkan info workshop
                infoWorkshop.style.display = 'block';
            } else {
                // Sembunyikan keduanya jika tidak ada yang dipilih
                kolomAlamat.style.display = 'none';
                inputAlamat.required = false;
                infoWorkshop.style.display = 'none';
            }
        });

        // Reset form saat modal ditutup
        $('#modalUploadPelunasan').on('hidden.bs.modal', function () {
            $(this).find('form').trigger('reset'); // Reset form
            kolomAlamat.style.display = 'none';
            inputAlamat.required = false;
            infoWorkshop.style.display = 'none';
        });

        const confirmButtons = document.querySelectorAll('.btn-konfirmasi-terima');
        confirmButtons.forEach(button => {
            button.addEventListener('click', function () {
                const orderId = this.dataset.orderId;

                Swal.fire({
                    title: 'Konfirmasi Penerimaan',
                    text: "Apakah Anda yakin ingin mengkonfirmasi bahwa pesanan ini sudah diterima?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Sudah Diterima!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Kirim request ke server
                        fetch('konfirmasi_penerimaan.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: 'order_id=' + orderId
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: data.message,
                                        icon: 'success'
                                    }).then(() => {
                                        // Reload halaman untuk melihat perubahan
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Gagal!',
                                        text: data.message,
                                        icon: 'error'
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire('Error', 'Terjadi kesalahan saat menghubungi server.', 'error');
                            });
                    }
                });
            });
        });
    });
</script>