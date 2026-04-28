<?php
/**
 * create_post.php
 * Handler untuk membuat postingan baru.
 * Memproses upload gambar/file, menyimpan postingan ke database,
 * lalu redirect ke halaman utama.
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

$content = sanitize($_POST['content'] ?? '');

// Validasi konten
if (empty($content)) {
    setFlash('error', 'Konten postingan tidak boleh kosong.');
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
if (mb_strlen($content) > 250) {
    setFlash('error', 'Konten maksimal 250 karakter.');
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

//fungsi uploadImage dipanggil untuk memproses upload gambar postingan
$image = isset($_FILES['image']) ? uploadImage($_FILES['image'], UPLOAD_POST) : '';

//fungsi uploadFile dipanggil untuk memproses upload file lampiran postingan
$file  = isset($_FILES['file'])  ? uploadFile($_FILES['file'],   UPLOAD_POST) : '';

//fungsi createPost dipanggil untuk menyimpan data postingan baru ke database
if (createPost((int)$currentUser['id'], $content, $image, $file)) {
    setFlash('success', 'Postingan berhasil dibuat!');
} else {
    setFlash('error', 'Gagal membuat postingan.');
}

header('Location: ' . BASE_URL . '/index.php');
exit;
