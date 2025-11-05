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
    <title>Makanan Khas</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container">

    <header>
        <div class="left">Makanan Khas</div>
        <div class="right">Hi, <?= $_SESSION['username'] ?></div>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a> |
        <a href="makanan.php">Makanan Khas</a> |
        <a href="logout.php">Keluar</a>
    </nav>

    <section class="content">
        <h3>Halaman Makanan Khas</h3>
        <p>Isi dengan konten dari Modul 4.</p>
    </section>

    <footer>
        <h2>FOOTER</h2>
    </footer>

</div>
</body>
</html>
