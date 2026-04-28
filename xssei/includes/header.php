<?php
/**
 * header.php
 * Komponen header umum: tag HTML awal, CSS, sidebar navigasi.
 * Di-include di setiap halaman yang membutuhkan layout utama.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$currentUser = isLoggedIn() ? getCurrentUser() : [];
$flash       = getFlash();
$trending    = getTrendingHashtags();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Xssei – Platform sosial media modern. Berbagi momen, ide, dan inspirasi.">
  <title><?= htmlspecialchars($pageTitle ?? 'Xssei') ?> | Xssei</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-wrapper">

  <!-- ═══ Sidebar ═══ -->
  <aside class="sidebar">
    <a href="<?= BASE_URL ?>/index.php" class="sidebar-logo">
      <span>Xssei</span>
    </a>

    <a href="<?= BASE_URL ?>/index.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">
      <span class="nav-icon">🏠</span><span>Beranda</span>
    </a>

    <?php if (isLoggedIn()): ?>
    <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $currentUser['id'] ?>" class="nav-item <?= basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : '' ?>">
      <span class="nav-icon">👤</span><span>Profil</span>
    </a>
    <?php endif; ?>

    <div class="sidebar-divider"></div>

    <?php if (isLoggedIn()): ?>
      <a href="<?= BASE_URL ?>/pages/logout.php" class="nav-item">
        <span class="nav-icon">🚪</span><span>Keluar</span>
      </a>
      <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $currentUser['id'] ?>" class="sidebar-user">
        <img src="<?= avatarUrl($currentUser['photo'] ?? '') ?>" alt="avatar">
        <div class="sidebar-user-info">
          <div class="sidebar-user-name"><?= htmlspecialchars($currentUser['username'] ?? '') ?></div>
          <div class="sidebar-user-handle">@<?= htmlspecialchars($currentUser['username'] ?? '') ?></div>
        </div>
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/pages/login.php" class="nav-item">
        <span class="nav-icon">🔑</span><span>Masuk</span>
      </a>
      <a href="<?= BASE_URL ?>/pages/register.php" class="nav-item">
        <span class="nav-icon">📝</span><span>Daftar</span>
      </a>
    <?php endif; ?>
  </aside>
  <!-- ═══ End Sidebar ═══ -->

  <!-- ═══ Konten Utama ═══ -->
  <main>
    <?php if ($flash): ?>
      <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>" data-auto-close style="margin:12px 20px 0">
        <?= htmlspecialchars($flash['msg']) ?>
      </div>
    <?php endif; ?>
