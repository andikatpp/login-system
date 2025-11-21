<?php
session_start();
require "config.php";

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($password, $row["password"])) {
        $_SESSION["login"] = true;
        $_SESSION["username"] = $row["username"];
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style-login.css">
</head>
<body>

<div class="login-box">
    <h2>Login</h2>

    <?php if (isset($error)): ?>
        <div class="alert">Username / Password salah!</div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="input-box">
            <input type="text" name="username" required placeholder="Username">
        </div>

        <div class="input-box">
            <input type="password" name="password" required placeholder="Password">
        </div>

        <button class="btn" type="submit" name="login">Login</button>

        <div class="register-link">
            <a href="register.php">Belum punya akun?</a>
        </div>
    </form>
</div>

</body>
</html>
