<?php
session_start();
require 'config.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Fetch products from database
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>AdminLTE - Data Produk</h1>
</div>

<div class="sidebar">
    <a href="index.php">🏠 Dashboard</a>
    <a class="active" href="products.php">📦 Data Produk</a>
    <a href="users.php">👤 Data User</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="card">
        <h2>Daftar Produk</h2>

        <a class="btn btn-add" href="add_product.php">+ Tambah Produk</a>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>

            <?php if(mysqli_num_rows($result) > 0): ?>
            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                <td>
                    <a class="btn btn-edit" href="edit_product.php?id=<?= $row['id'] ?>">Edit</a>
                    <a class="btn btn-delete" href="delete_product.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada data produk</td>
            </tr>
            <?php endif; ?>

        </table>
    </div>
</div>

</body>
</html>
