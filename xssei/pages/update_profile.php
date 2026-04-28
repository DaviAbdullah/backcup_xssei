<?php
/**
 * update_profile.php
 * Handler untuk memperbarui bio dan foto profil user yang sedang login.
 * Memproses upload foto baru dan menyimpan perubahan ke database.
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

$userId = (int)$currentUser['id'];
$bio    = sanitize($_POST['bio'] ?? '');

// Ambil data user lama untuk cek foto lama
$oldUser = getUserById($userId);
$photo   = $oldUser['photo'] ?? '';

// Proses upload foto profil baru jika ada
if (!empty($_FILES['photo']['name'])) {
    //fungsi uploadImage dipanggil untuk memproses upload foto profil baru
    $newPhoto = uploadImage($_FILES['photo'], UPLOAD_PROFILE);
    if ($newPhoto) {
        // Hapus foto lama dari server jika ada
        if (!empty($photo) && file_exists(UPLOAD_PROFILE . $photo)) {
            @unlink(UPLOAD_PROFILE . $photo);
        }
        $photo = $newPhoto;
    }
}

//fungsi updateProfile dipanggil untuk menyimpan bio dan foto baru ke database
if (updateProfile($userId, $bio, $photo)) {
    setFlash('success', 'Profil berhasil diperbarui!');
} else {
    setFlash('error', 'Gagal memperbarui profil.');
}

header('Location: ' . BASE_URL . '/pages/profile.php?id=' . $userId);
exit;
