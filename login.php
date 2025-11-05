<?php
session_start();

// daftar akun yang diizinkan login
$users = [
    "Admin" => "pass@admiN1",
    "Anita" => "pass@anitA2",
    "Sapta" => "pass@saptA3",
    "Aqhiel" => "pass@aqhieL9" // ganti sesuai username & password kamu
];

$message = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!array_key_exists($username, $users)) {
        $message = "Username tidak terdaftar";
    } elseif ($users[$username] !== $password) {
        $message = "Password yang dimasukkan salah";
    } else {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div class="container">

    <header>
        <h2>HEADER</h2>
    </header>

    <section class="content">
        <h3>Login</h3>

        <?php if($message != ""): ?>
            <p class="error"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Username</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit" name="login">Login</button>
        </form>
    </section>

    <footer>
        <h2>FOOTER</h2>
    </footer>

</div>
</body>
</html>
