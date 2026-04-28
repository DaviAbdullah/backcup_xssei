<?php
/**
 * post.php
 * Halaman detail satu postingan beserta semua komentarnya.
 * User login dapat menambah komentar dengan teks, gambar, dan file.
 * Pemilik komentar dapat mengedit dan menghapus komentar mereka.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Ambil ID postingan dari query string
$postId = (int)($_GET['id'] ?? 0);
$post   = getPostById($postId);
if (!$post) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Ambil semua komentar postingan ini
$comments  = getCommentsByPost($postId);
$pageTitle = 'Postingan oleh @' . $post['username'];

include __DIR__ . '/../includes/header.php';
?>

<!-- Header halaman -->
<div class="page-header">
  <h1>💬 Detail Postingan</h1>
  <a href="<?= BASE_URL ?>/index.php" class="btn btn-ghost btn-sm">← Kembali</a>
</div>

<!-- Detail Post Utama -->
<article class="post-card" style="border-bottom:2px solid var(--border)">
  <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $post['user_id'] ?>">
    <img src="<?= avatarUrl($post['photo']) ?>" class="post-avatar" alt="avatar">
  </a>
  <div class="post-body">
    <div class="post-header">
      <span class="post-username">
        <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $post['user_id'] ?>">
          <?= htmlspecialchars($post['username']) ?>
        </a>
      </span>
      <span class="post-time">· <?= timeAgo($post['created_at']) ?></span>
      <?php if ($post['created_at'] !== $post['updated_at']): ?>
        <span class="post-time">(diedit)</span>
      <?php endif; ?>
    </div>

    <div class="post-content" style="font-size:17px"><?= linkifyHashtags($post['content']) ?></div>

    <?php if (!empty($post['image'])): ?>
      <img src="<?= BASE_URL ?>/uploads/posts/<?= htmlspecialchars($post['image']) ?>"
           class="post-image" alt="post image">
    <?php endif; ?>

    <?php if (!empty($post['file'])): ?>
      <a href="<?= BASE_URL ?>/uploads/posts/<?= htmlspecialchars($post['file']) ?>"
         class="post-file" target="_blank">
        📎 <?= htmlspecialchars($post['file']) ?>
      </a>
    <?php endif; ?>

    <?php if (isLoggedIn() && $currentUser['id'] == $post['user_id']): ?>
      <div class="post-footer">
        <a href="<?= BASE_URL ?>/pages/edit_post.php?id=<?= $post['id'] ?>" class="post-action edit">
          ✏️ Edit
        </a>
        <a href="<?= BASE_URL ?>/pages/delete_post.php?id=<?= $post['id'] ?>"
           class="post-action delete"
           data-confirm="Hapus postingan ini?">
          🗑️ Hapus
        </a>
      </div>
    <?php endif; ?>
  </div>
</article>

<!-- Form Tambah Komentar -->
<?php if (isLoggedIn()): ?>
<div class="composer" style="padding:16px 20px">
  <img src="<?= avatarUrl($currentUser['photo'] ?? '') ?>" class="composer-avatar" alt="avatar">
  <div class="composer-body">
    <form method="POST" action="<?= BASE_URL ?>/pages/create_comment.php" enctype="multipart/form-data">
      <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
      <textarea id="comment_content" name="content" class="composer-input"
                placeholder="Tulis komentarmu... Gunakan #hashtag"
                data-maxlength="250" maxlength="250" required rows="2"></textarea>
      <div class="composer-actions">
        <label class="composer-icon-btn" title="Upload gambar">
          <span class="icon">🖼️</span> Gambar
          <input type="file" name="image" accept="image/*"
                 data-preview="cmt-img-prev" style="display:none">
        </label>
        <label class="composer-icon-btn" title="Upload file">
          <span class="icon">📎</span> File
          <input type="file" name="file"
                 data-preview="cmt-file-prev" style="display:none">
        </label>
        <div id="comment_content_counter" class="char-counter"></div>
        <button type="submit" class="btn btn-primary btn-sm" style="margin-left:auto">💬 Kirim</button>
      </div>
      <div id="cmt-img-prev"  class="file-preview-wrap"></div>
      <div id="cmt-file-prev" class="file-preview-wrap"></div>
    </form>
  </div>
</div>
<?php else: ?>
  <div style="padding:16px 20px;color:var(--text-muted);font-size:14px">
    <a href="<?= BASE_URL ?>/pages/login.php">Masuk</a> untuk berkomentar.
  </div>
<?php endif; ?>

<!-- Daftar Komentar -->
<div class="section-title">
  <?= count($comments) ?> Komentar
</div>

<?php if (empty($comments)): ?>
  <div class="empty-state" style="padding:30px 20px">
    <div class="empty-icon">💬</div>
    <p>Belum ada komentar. Jadilah yang pertama!</p>
  </div>
<?php else: ?>
  <?php foreach ($comments as $c): ?>
  <div class="comment-card">
    <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $c['user_id'] ?>">
      <img src="<?= avatarUrl($c['photo']) ?>" class="comment-avatar" alt="avatar">
    </a>
    <div class="comment-body">
      <div class="comment-header">
        <span class="comment-username">
          <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $c['user_id'] ?>"
             style="color:var(--text-primary)">
            <?= htmlspecialchars($c['username']) ?>
          </a>
        </span>
        <span class="comment-time">· <?= timeAgo($c['created_at']) ?></span>
        <?php if ($c['created_at'] !== $c['updated_at']): ?>
          <span class="comment-time">(diedit)</span>
        <?php endif; ?>
      </div>

      <div class="comment-content"><?= linkifyHashtags($c['content']) ?></div>

      <?php if (!empty($c['image'])): ?>
        <img src="<?= BASE_URL ?>/uploads/posts/<?= htmlspecialchars($c['image']) ?>"
             style="margin-top:8px;max-height:200px;border-radius:8px;border:1px solid var(--border)"
             alt="comment image">
      <?php endif; ?>

      <?php if (!empty($c['file'])): ?>
        <a href="<?= BASE_URL ?>/uploads/posts/<?= htmlspecialchars($c['file']) ?>"
           class="post-file" target="_blank" style="margin-top:6px">
          📎 <?= htmlspecialchars($c['file']) ?>
        </a>
      <?php endif; ?>

      <?php if (isLoggedIn() && $currentUser['id'] == $c['user_id']): ?>
        <div class="post-footer" style="margin-top:6px">
          <a href="<?= BASE_URL ?>/pages/edit_comment.php?id=<?= $c['id'] ?>&post_id=<?= $postId ?>"
             class="post-action edit">✏️ Edit</a>
          <a href="<?= BASE_URL ?>/pages/delete_comment.php?id=<?= $c['id'] ?>&post_id=<?= $postId ?>"
             class="post-action delete"
             data-confirm="Hapus komentar ini?">🗑️ Hapus</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
