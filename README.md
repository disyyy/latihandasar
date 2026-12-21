# 📚 Latihan Dasar PHP: Login & Register

Latihan PHP native: sistem **registrasi, login, dan dashboard** berbasis session dengan database MySQL. Dibuat untuk mata kuliah Pemrograman Aplikasi Web.

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-mysqli-4479A1?logo=mysql&logoColor=white)

## ✨ Fitur

- **Register & login** dengan session PHP
- **Dashboard terproteksi**: hanya bisa diakses setelah login, ada tombol logout
- **Keamanan dasar**
  - Prepared statements (`mysqli::prepare`), aman dari SQL injection
  - Password disimpan dengan `password_hash` (bcrypt); akun lama dengan hash SHA-256 otomatis di-upgrade saat login
  - Output di-escape dengan `htmlspecialchars`, aman dari XSS
  - `session_regenerate_id` setelah login, mencegah session fixation

## 📂 Struktur

```
latihandasar/
├── index.php        # Halaman utama
├── register.php     # Form & logika registrasi
├── login.php        # Form & logika login
├── dashboard.php    # Halaman setelah login + logout
├── service/
│   └── database.php # Koneksi MySQL
├── layout/          # Header & footer
└── style.css
```

## 🚀 Cara Menjalankan

1. Jalankan Apache + MySQL (XAMPP / Laragon / Herd).
2. Buat database dan tabel:

   ```sql
   CREATE DATABASE bukutamu;
   USE bukutamu;
   CREATE TABLE user (
       id INT AUTO_INCREMENT PRIMARY KEY,
       username VARCHAR(50) NOT NULL UNIQUE,
       password VARCHAR(255) NOT NULL
   );
   ```

3. Sesuaikan kredensial di `latihandasar/service/database.php` bila perlu.
4. Salin folder ke `htdocs`, lalu buka `http://localhost/latihandasar/latihandasar/`.
   Atau tanpa XAMPP: `php -S localhost:8000 -t latihandasar` lalu buka `http://localhost:8000`.

## 👤 Author

**Syafiq Albari** · [GitHub](https://github.com/disyyy)
