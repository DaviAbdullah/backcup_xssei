<?php
/**
 * delete_post.php
 * Handler untuk menghapus postingan milik user yang sedang login.
 * Verifikasi kepemilikan sebelum melakukan penghapusan dari database.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Wajib login
requireLogin();
$currentUser = getCurrentUser();

$postId = (int)($_GET['id'] ?? 0);

//fungsi deletePost dipanggil untuk menghapus postingan dan file lampirannya
if ($postId > 0 && deletePost($postId, (int)$currentUser['id'])) {
    setFlash('success', 'Postingan berhasil dihapus.');
} else {
    setFlash('error', 'Gagal menghapus postingan.');
}

header('Location: ' . BASE_URL . '/index.php');
exit;
