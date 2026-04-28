<?php
/**
 * delete_comment.php
 * Handler untuk menghapus komentar milik user yang sedang login.
 * Verifikasi kepemilikan sebelum menghapus dari database dan server.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Wajib login
requireLogin();
$currentUser = getCurrentUser();

$commentId = (int)($_GET['id'] ?? 0);
$postId    = (int)($_GET['post_id'] ?? 0);

//fungsi deleteComment dipanggil untuk menghapus komentar dan file lampirannya
if ($commentId > 0 && deleteComment($commentId, (int)$currentUser['id'])) {
    setFlash('success', 'Komentar berhasil dihapus.');
} else {
    setFlash('error', 'Gagal menghapus komentar.');
}

header('Location: ' . BASE_URL . '/pages/post.php?id=' . $postId);
exit;
