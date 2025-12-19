<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$description = $_POST['description'];

$query = "UPDATE products SET 
            name='$name',
            category='$category',
            price='$price',
            stock='$stock',
            description='$description'
          WHERE id=$id";

$connect->query($query);

header("Location: index.php");