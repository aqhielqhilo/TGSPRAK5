<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container">

    <header>
        <div class="left">Dashboard</div>
        <div class="right">Hi, <?= $_SESSION['username'] ?></div>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a> |
        <a href="makanan.php">Makanan Khas</a> |
        <a href="logout.php">Keluar</a>
    </nav>

    <section class="content">
        <h2>Anda telah berhasil login</h2>
    </section>

    <footer>
        <h2>FOOTER</h2>
    </footer>

</div>
</body>
</html>
