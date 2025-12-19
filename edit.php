<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'];
$result = $connect->query("SELECT * FROM products WHERE id=$id");
$data = $result->fetch_assoc();
?>

<h2>Edit Produk</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <label>Nama Produk</label>
    <input type="text" name="name" value="<?= $data['name'] ?>">

    <label>Kategori</label>
    <select name="category">
        <option <?= $data['category']=="Gelang Benang"?'selected':'' ?>>Gelang Benang</option>
        <option <?= $data['category']=="Rajut"?'selected':'' ?>>Rajut</option>
        <option <?= $data['category']=="Kartu Pop-Up"?'selected':'' ?>>Kartu Pop-Up</option>
        <option <?= $data['category']=="Makrame"?'selected':'' ?>>Makrame</option>
        <option <?= $data['category']=="Taplak Kain Perca"?'selected':'' ?>>Taplak Kain Perca</option>
    </select>

    <label>Harga</label>
    <input type="number" name="price" value="<?= $data['price'] ?>">

    <label>Stok</label>
    <input type="number" name="stock" value="<?= $data['stock'] ?>">

    <label>Deskripsi</label>
    <textarea name="description"><?= $data['description'] ?></textarea>

    <button class="btn" type="submit">Update</button>
</form>

<?php include 'footer.php'; ?>