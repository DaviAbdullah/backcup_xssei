<?php
/**
 * auth.php
 * Fungsi-fungsi autentikasi: cek login, redirect, registrasi, dan logout user.
 */

require_once __DIR__ . '/config.php';

//fungsi untuk mengecek apakah user saat ini sudah login
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

//fungsi untuk memaksa redirect ke halaman login jika belum login
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/pages/login.php');
        exit;
    }
}

//fungsi untuk mendaftarkan user baru ke database
function registerUser(string $username, string $email, string $password): array {
    $conn = getConnection();
    // Cek apakah username atau email sudah dipakai
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conn->close();
        return ['success' => false, 'message' => 'Username atau email sudah terdaftar.'];
    }
    $stmt->close();

    // Hash password dan simpan user baru
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $username, $email, $hash);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        return ['success' => true];
    }
    $stmt->close();
    $conn->close();
    return ['success' => false, 'message' => 'Gagal mendaftar. Coba lagi.'];
}

//fungsi untuk memproses login user dengan validasi password hash
function loginUser(string $username, string $password): array {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($id, $uname, $hash);
    if ($stmt->fetch() && password_verify($password, $hash)) {
        $_SESSION['user_id']   = $id;
        $_SESSION['username']  = $uname;
        $stmt->close();
        $conn->close();
        return ['success' => true];
    }
    $stmt->close();
    $conn->close();
    return ['success' => false, 'message' => 'Username atau password salah.'];
}

//fungsi untuk menghancurkan sesi user dan melakukan logout
function logoutUser(): void {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . '/pages/login.php');
    exit;
}

//fungsi untuk mengambil data lengkap user yang sedang login dari database
function getCurrentUser(): array {
    if (!isLoggedIn()) return [];
    $conn = getConnection();
    $id   = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT id, username, email, bio, photo FROM users WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $result ?? [];
}
?>
