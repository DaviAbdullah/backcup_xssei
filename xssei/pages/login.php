<?php
/**
 * login.php
 * Halaman login pengguna Xssei.
 * Memproses form login dan redirect ke beranda jika berhasil.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Redirect ke beranda jika sudah login
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';

// Proses form login saat POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $result = loginUser($username, $password);
        if ($result['success']) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}

//fungsi untuk sanitize input (dipanggil inline)
function sanitize(string $s): string { return trim(strip_tags($s)); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk | Xssei</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <h1>Xssei</h1>
      <p>Masuk ke akunmu dan mulai berbagi</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input type="text" id="username" name="username" class="form-control"
               placeholder="Masukkan username" required
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px">
        🔑 Masuk
      </button>
    </form>

    <div class="auth-footer">
      Belum punya akun? <a href="<?= BASE_URL ?>/pages/register.php">Daftar sekarang</a>
    </div>
  </div>
</div>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
