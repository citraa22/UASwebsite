<?php include 'header.php'; ?>

<div class="container mt-4">
    <h3>Tambah Produk Handmade</h3>

    <form action="store.php" method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <select name="category" class="form-control">
                <option>Gelang Benang</option>
                <option>Rajut</option>
                <option>Kartu Pop-up</option>
                <option>Makrame</option>
                <option>Taplak Kain Perca</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Foto Produk</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>
</div>

<?php include 'footer.php'; ?>