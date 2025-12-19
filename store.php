<?php
include 'db.php';

$name        = $_POST['name'];
$category    = $_POST['category'];
$price       = $_POST['price'];
$stock       = $_POST['stock'];
$description = $_POST['description'];

$imagename = $_FILES['image']['name'];
$tmp_name   = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp_name, "uploads/" . $imagename);

$query = "INSERT INTO products 
(name, category, price, stock, description, image)
VALUES 
('$name', '$category', '$price', '$stock', '$description', '$imagename')";

$result = mysqli_query($connect, $query);

if ($result) {
    header("Location: index.php");
} else {
    echo "Data gagal disimpan <br>";
    echo "Error: " . mysqli_error($connect);
}
?>