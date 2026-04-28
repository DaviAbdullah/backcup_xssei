<?php
/**
 * create_comment.php
 * Handler untuk membuat komentar baru pada sebuah postingan.
 * Memproses upload gambar/file komentar dan menyimpan ke database.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Wajib login
requireLogin();
$currentUser = getCurrentUser();

// Hanya terima method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$postId  = (int)($_POST['post_id'] ?? 0);
$content = sanitize($_POST['content'] ?? '');

// Validasi input
if ($postId <= 0 || empty($content)) {
    setFlash('error', 'Data komentar tidak valid.');
    header('Location: ' . BASE_URL . '/pages/post.php?id=' . $postId);
    exit;
}
if (mb_strlen($content) > 250) {
    setFlash('error', 'Komentar maksimal 250 karakter.');
    header('Location: ' . BASE_URL . '/pages/post.php?id=' . $postId);
    exit;
}

//fungsi uploadImage dipanggil untuk memproses upload gambar komentar
$image = isset($_FILES['image']) ? uploadImage($_FILES['image'], UPLOAD_POST) : '';

//fungsi uploadFile dipanggil untuk memproses upload file lampiran komentar
$file  = isset($_FILES['file'])  ? uploadFile($_FILES['file'],   UPLOAD_POST) : '';

//fungsi createComment dipanggil untuk menyimpan komentar baru ke database
if (createComment($postId, (int)$currentUser['id'], $content, $image, $file)) {
    setFlash('success', 'Komentar berhasil ditambahkan.');
} else {
    setFlash('error', 'Gagal menambahkan komentar.');
}

header('Location: ' . BASE_URL . '/pages/post.php?id=' . $postId);
exit;
