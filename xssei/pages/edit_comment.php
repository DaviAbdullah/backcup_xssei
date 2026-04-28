<?php
/**
 * edit_comment.php
 * Halaman untuk mengedit komentar milik user yang sedang login.
 * Memverifikasi kepemilikan sebelum menampilkan form edit.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Wajib login
requireLogin();
$currentUser = getCurrentUser();

$commentId = (int)($_GET['id'] ?? 0);
$postId    = (int)($_GET['post_id'] ?? 0);
$comment   = getCommentById($commentId);

// Validasi: komentar harus ada dan milik user ini
if (!$comment || $comment['user_id'] != $currentUser['id']) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';

// Proses update komentar saat form di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = sanitize($_POST['content'] ?? '');
    $pid     = (int)($_POST['post_id'] ?? $comment['post_id']);
    if (empty($content)) {
        $error = 'Komentar tidak boleh kosong.';
    } elseif (mb_strlen($content) > 250) {
        $error = 'Komentar maksimal 250 karakter.';
    } else {
        //fungsi updateComment dipanggil untuk menyimpan perubahan komentar ke database
        if (updateComment($commentId, $currentUser['id'], $content)) {
            setFlash('success', 'Komentar berhasil diperbarui.');
            header('Location: ' . BASE_URL . '/pages/post.php?id=' . $pid);
            exit;
        }
        $error = 'Gagal memperbarui komentar.';
    }
}

$pageTitle = 'Edit Komentar';
include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <h1>✏️ Edit Komentar</h1>
  <a href="<?= BASE_URL ?>/pages/post.php?id=<?= $comment['post_id'] ?>" class="btn btn-ghost btn-sm">← Batal</a>
</div>

<div class="edit-page">
  <?php if ($error): ?>
    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <input type="hidden" name="post_id" value="<?= $comment['post_id'] ?>">
    <div class="form-group">
      <label class="form-label" for="content">Isi Komentar</label>
      <textarea id="content" name="content" class="form-control"
                data-maxlength="250" maxlength="250" required rows="4"
                placeholder="Gunakan #hashtag"><?= htmlspecialchars($comment['content']) ?></textarea>
      <div id="content_counter" class="char-counter" style="text-align:right;margin-top:4px"></div>
    </div>

    <?php if (!empty($comment['image'])): ?>
      <div class="form-group">
        <label class="form-label">Gambar Saat Ini</label>
        <img src="<?= BASE_URL ?>/uploads/posts/<?= htmlspecialchars($comment['image']) ?>"
             style="max-height:150px;border-radius:8px;border:1px solid var(--border)">
      </div>
    <?php endif; ?>

    <div style="display:flex;gap:10px;justify-content:flex-end">
      <a href="<?= BASE_URL ?>/pages/post.php?id=<?= $comment['post_id'] ?>" class="btn btn-ghost">Batal</a>
      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
