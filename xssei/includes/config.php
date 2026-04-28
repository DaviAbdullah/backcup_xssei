<?php
/**
 * config.php
 * Konfigurasi koneksi database dan konstanta global aplikasi Xssei.
 */

date_default_timezone_set('Asia/Jakarta');

// Konstanta konfigurasi database
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'xssei');

// Konstanta path aplikasi
define('BASE_URL', 'http://localhost/xssei');
define('UPLOAD_PROFILE', __DIR__ . '/../uploads/profiles/');
define('UPLOAD_POST',    __DIR__ . '/../uploads/posts/');

// Ukuran maksimum upload file (5MB)
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

// Ekstensi gambar yang diizinkan
define('ALLOWED_IMG_EXT', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Mulai sesi PHP jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//fungsi untuk membuat koneksi ke database dan mengembalikan objek mysqli
function getConnection(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Koneksi database gagal: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>
