<?php
session_start();
require "config.php";

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$users = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>AdminLTE - Data User</h1>
</div>

<div class="sidebar">
    <a href="index.php">🏠 Dashboard</a>
    <a href="products.php">📦 Data Produk</a>
    <a class="active" href="users.php">👤 Data User</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="card">
        <h2>Daftar User</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?= $row["id"] ?></td>
                <td><?= $row["username"] ?></td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>
</div>

</body>
</html>
