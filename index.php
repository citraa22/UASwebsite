<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Produk Handmade</h3>
        <a href="create.php" class="btn btn-primary">Tambah Produk</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $data = mysqli_query($connect, "SELECT * FROM products");
        while ($row = mysqli_fetch_assoc($data)) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <img src="uploads/<?= $row['image'] ?>" width="80">
                </td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['category'] ?></td>
                <td>Rp <?= number_format($row['price']) ?></td>
                <td><?= $row['stock'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

<?php include 'footer.php'; ?>