<?php
/**
 * create_db.php
 * Script untuk membuat database dan tabel-tabel yang diperlukan aplikasi Xssei.
 * Jalankan sekali saat setup awal melalui browser: http://localhost/xssei/database/create_db.php
 */

// Koneksi ke MySQL tanpa memilih database terlebih dahulu
$host = '127.0.0.1';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die('Koneksi gagal: ' . $conn->connect_error);
}

// Buat database xssei jika belum ada
$conn->query("CREATE DATABASE IF NOT EXISTS xssei CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db('xssei');

// Tabel users - menyimpan data akun pengguna
$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        username   VARCHAR(50)  UNIQUE NOT NULL,
        email      VARCHAR(100) UNIQUE NOT NULL,
        password   VARCHAR(255) NOT NULL,
        bio        TEXT         NULL,
        photo      VARCHAR(255) DEFAULT '',
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

// Tabel posts - menyimpan postingan user
$conn->query("
    CREATE TABLE IF NOT EXISTS posts (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        user_id    INT  NOT NULL,
        content    TEXT NOT NULL,
        image      VARCHAR(255) DEFAULT '',
        file       VARCHAR(255) DEFAULT '',
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
") or die('Error posts: '.$conn->error);

// Tabel comments - menyimpan komentar pada postingan
$conn->query("
    CREATE TABLE IF NOT EXISTS comments (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        post_id    INT  NOT NULL,
        user_id    INT  NOT NULL,
        content    TEXT NOT NULL,
        image      VARCHAR(255) DEFAULT '',
        file       VARCHAR(255) DEFAULT '',
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
") or die('Error comments: '.$conn->error);

$conn->close();
echo "<h2 style='font-family:sans-serif;color:green;'>✅ Database & tabel berhasil dibuat! <a href='/xssei/pages/login.php'>Klik di sini untuk login</a></h2>";
?>
