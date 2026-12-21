<?php
include "service/database.php"; // Memanggil koneksi database
session_start(); // Memulai session

// Cek apakah pengguna sudah login, jika ya, arahkan ke dashboard
if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
    exit();
}

// Logika saat tombol 'login' di-submit
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Prepared statement: input pengguna tidak pernah ditempel langsung ke query (aman dari SQL injection)
    $stmt = $db->prepare("SELECT username, password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $valid = false;
    if ($data) {
        if (password_verify($password, $data["password"])) {
            $valid = true;
        } elseif (hash_equals($data["password"], hash("sha256", $password))) {
            // Akun lama (hash SHA-256): izinkan login sekali, lalu upgrade ke password_hash
            $valid = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $up = $db->prepare("UPDATE user SET password = ? WHERE username = ?");
            $up->bind_param("ss", $newHash, $data["username"]);
            $up->execute();
            $up->close();
        }
    }

    if ($valid) {
        session_regenerate_id(true);
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;

        header("location:dashboard.php");
        exit();
    } else {
        echo "<script>alert('Akun GAGAL, Silahkan Coba Lagi!');</script>";
    }

    $db->close();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · Buku Tamu</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <?php include "layout/header.html" ?>
    <main>
        <h3>Masukan AKUN</h3>
        <form action="login.php" method="POST">
            <input type="text" placeholder="Username" name="username"/>
            <input type="password" placeholder="Password" name="password"/>
            <button type="submit" name="login">Login</button>
        </form>
    </main>
    <?php include "layout/footer.html" ?>
</body>
</html>