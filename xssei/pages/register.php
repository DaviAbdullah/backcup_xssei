<?php
/**
 * register.php
 * Halaman registrasi akun baru Xssei.
 * Memvalidasi input dan membuat akun user baru ke database.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error   = '';
$success = '';

//fungsi untuk sanitize string input
function sanitize(string $s): string { return trim(strip_tags($s)); }

// Proses form registrasi saat POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = sanitize($_POST['username'] ?? '');
    $email     = sanitize($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    // Validasi input
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username harus 3–50 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $result = registerUser($username, $email, $password);
        if ($result['success']) {
            $success = 'Akun berhasil dibuat! Silakan masuk.';
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar | Xssei</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <h1>Xssei</h1>
      <p>Buat akun dan bergabung bersama kami</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?>
        <a href="<?= BASE_URL ?>/pages/login.php">Masuk sekarang</a>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control"
               placeholder="Pilih username unikmu" required minlength="3" maxlength="50"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="email@contoh.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Minimal 6 karakter" required minlength="6">
      </div>
      <div class="form-group">
        <label class="form-label" for="password2">Konfirmasi Password</label>
        <input type="password" id="password2" name="password2" class="form-control"
               placeholder="Ulangi password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px">
        📝 Daftar Sekarang
      </button>
    </form>

    <div class="auth-footer">
      Sudah punya akun? <a href="<?= BASE_URL ?>/pages/login.php">Masuk di sini</a>
    </div>
  </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
