<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Selamat datang, <?php echo $_SESSION['username']; ?>!</h2>

<ul>
    <li><a href="products.php">Kelola Data Produk</a></li>
    <li><a href="logout.php">Logout</a></li>
</ul>

</body>
</html>
