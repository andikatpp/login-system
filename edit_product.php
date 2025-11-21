<?php
session_start();
require 'config.php'; // pastikan di sini $conn sudah dibuat

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Validasi id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int)$_GET['id'];
$productQuery = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");

if (mysqli_num_rows($productQuery) == 0) {
    echo "Produk tidak ditemukan!";
    exit;
}

$data = mysqli_fetch_assoc($productQuery);

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float)$_POST['price'];

    $updateQuery = "UPDATE products SET name='$name', price='$price' WHERE id=$id";
    if (mysqli_query($conn, $updateQuery)) {
        header("Location: products.php");
        exit;
    } else {
        $error = "Terjadi kesalahan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>AdminLTE - Edit Produk</h1>
</div>

<div class="sidebar">
    <a href="index.php">🏠 Dashboard</a>
    <a href="products.php">📦 Data Produk</a>
    <a href="users.php">👤 Data User</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="card">
        <h2>Edit Produk</h2>

        <a href="products.php" class="btn btn-add">← Kembali ke Produk</a>

        <?php if(isset($error)) echo "<div style='color: red; margin: 10px 0;'>$error</div>"; ?>

        <form method="POST" style="margin-top: 20px;">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Nama Produk</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']); ?>" required
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px;">Harga</label>
                <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($data['price']); ?>" required
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>

            <button type="submit" name="update" class="btn btn-add">Update Produk</button>
        </form>
    </div>
</div>

</body>
</html>