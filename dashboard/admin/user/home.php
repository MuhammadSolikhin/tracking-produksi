<?php
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksidb, $_GET['search']) : '';
$query = "SELECT * FROM users";

if (!empty($search)) {
    $query .= " WHERE nama LIKE '%$search%'";
}

$users = mysqli_query($koneksidb, $query);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">

        <a href="create.php" class="btn btn-primary mb-3">Tambah User</a>
        <form class="form-inline" method="GET">
            <input type="text" name="search" class="form-control" placeholder="Cari username..."
                value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
            <button type="submit" class="btn btn-secondary ml-2">Cari</button>
        </form>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['role']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>

                        <a href="#" class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $row['id'] ?>)">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Nama</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </tfoot>
    </table>
</div>

<script>
    function confirmDelete(id) {
        var baseUrl = "<?= base_url('dashboard/admin/user/delete.php') ?>";

        Swal.fire({
            title: 'Yakin mau hapus?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = baseUrl + '?id=' + id;
            }
        })
    }
</script>