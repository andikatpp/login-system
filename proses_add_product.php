<?php
include "config.php";

if (isset($_POST['submit'])) {

    $name  = mysqli_real_escape_string($conn, $_POST['nama']);
    $price = mysqli_real_escape_string($conn, $_POST['harga']);

    $query = mysqli_query($conn, "INSERT INTO products (name, price) VALUES ('$name', '$price')");

    if ($query) {
        header("Location: products.php?success=1");
    } else {
        echo "Gagal menambah produk!";
    }
}
?>
