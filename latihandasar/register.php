<?php
include "service/database.php"; // Memanggil koneksi database
session_start(); // Memulai session

// --- Perbaikan 2: Inisialisasi Variabel untuk menghindari Warning Undefined Variable ---
$_register_message = "";
// -------------------------------------------------------------------------------------

// Cek apakah pengguna sudah login, jika ya, arahkan ke dashboard
if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
    exit();
}

// Logika saat tombol 'register' di-submit
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // password_hash memakai bcrypt + salt acak (lebih aman dari SHA-256 biasa)
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Prepared statement: aman dari SQL injection
        $stmt = $db->prepare("INSERT INTO user (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hash_password);

        if ($stmt->execute()) {
            // Jika berhasil
            echo "<script>alert('User Baru berhasil ditambahkan!');</script>";
            $_register_message = "User Baru Berhasil ditambahkan";
            
            // Redirect ke halaman login setelah registrasi berhasil (Opsional)
            // header("location: login.php");
            // exit();

        } else {
            // Jika gagal
            echo "<script>alert('User Baru GAGAL, Silahkan Coba Lagi!');</script>";
            $_register_message = "User Baru GAGAL, Silahkan Coba Lagi!";
        }
    } catch (mysqli_sql_exception $e) {
        // Menangani error jika username sudah ada (Unique Key Constraint)
        echo "<script>alert('User Sudah Ada, Silahkan Ganti yang lain!');</script>";
    }
    
    $db->close(); // Tutup koneksi database
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register · Buku Tamu</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <?php include "layout/header.html" ?>
    <main>
        <h3>DAFTAR AKUN</h3>
        <i><?= htmlspecialchars($_register_message) ?></i>
        <form action="register.php" method="POST">
            <input type="text" placeholder="Username" name="username"/>
            <input type="password" placeholder="Password" name="password"/>
            <button type="submit" name="register">Register</button>
        </form>
    </main>
    <?php include "layout/footer.html" ?>
</body>
</html>