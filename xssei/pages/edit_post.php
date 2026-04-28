<?php
/**
 * edit_post.php
 * Halaman untuk mengedit konten postingan milik user yang sedang login.
 * Memverifikasi kepemilikan sebelum menampilkan form edit.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Wajib login
requireLogin();
$currentUser = getCurrentUser();

$postId = (int)($_GET['id'] ?? 0);
$post   = getPostById($postId);

// Validasi: post harus ada dan milik user ini
if (!$post || $post['user_id'] != $currentUser['id']) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';

// Proses update postingan saat form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = sanitize($_POST['content'] ?? '');
    if (empty($content)) {
        $error = 'Konten postingan tidak boleh kosong.';
    } elseif (mb_strlen($content) > 250) {
        $error = 'Konten maksimal 250 karakter.';
    } else {
        //fungsi updatePost dipanggil untuk menyimpan perubahan ke database
        if (updatePost($postId, $currentUser['id'], $content)) {
            setFlash('success', 'Postingan berhasil diperbarui.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        $error = 'Gagal memperbarui postingan.';
    }
}

$pageTitle = 'Edit Postingan';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <h1>✏️ Edit Postingan</h1>
  <a href="<?= BASE_URL ?>/index.php" class="btn btn-ghost btn-sm">← Batal</a>
</div>

<div class="edit-page">
  <?php if ($error): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="form-group">
      <label class="form-label" for="content">Konten Postingan</label>
      <textarea id="content" name="content" class="form-control"
                data-maxlength="250" maxlength="250" required rows="5"
                placeholder="Gunakan #hashtag untuk kategorisasi"><?= htmlspecialchars($post['content']) ?></textarea>
      <div id="content_counter" class="char-counter" style="text-align:right;margin-top:4px"></div>
    </div>

    <?php if (!empty($post['image'])): ?>
      <div class="form-group">
        <label class="form-label">Gambar Saat Ini</label>
        <img src="<?= BASE_URL ?>/uploads/posts/<?= htmlspecialchars($post['image']) ?>"
             style="max-height:180px;border-radius:8px;border:1px solid var(--border)">
      </div>
    <?php endif; ?>

    <div style="display:flex;gap:10px;justify-content:flex-end">
      <a href="<?= BASE_URL ?>/index.php" class="btn btn-ghost">Batal</a>
      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
