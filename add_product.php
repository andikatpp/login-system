<?php
session_start();
require 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>AdminLTE - Tambah Produk</h1>
</div>

<div class="sidebar">
    <a href="index.php">🏠 Dashboard</a>
    <a href="products.php">📦 Data Produk</a>
    <a href="users.php">👤 Data User</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="card">
        <h2>Tambah Produk</h2>

        <a href="products.php" class="btn btn-add">← Kembali ke Produk</a>

        <form action="proses_add_product.php" method="POST" style="margin-top: 20px;">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama Produk</label>
                <input type="text" name="nama" placeholder="Nama produk" required
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Harga</label>
                <input type="number" name="harga" placeholder="Harga" required
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <button type="submit" name="submit" class="btn btn-add">Tambah Produk</button>
        </form>
    </div>
</div>

</body>
</html>
