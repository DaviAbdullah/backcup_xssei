<?php
/**
 * index.php
 * Halaman utama (feed) Xssei.
 * Menampilkan semua postingan diurutkan terbaru, dengan filter hashtag.
 * User yang sudah login dapat membuat postingan baru.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Beranda';

// Ambil filter hashtag dari query string
$hashtag = sanitize($_GET['hashtag'] ?? '');

// Ambil semua postingan
$posts = getAllPosts($hashtag);

include __DIR__ . '/includes/header.php';
?>

<!-- Header halaman -->
<div class="page-header">
  <h1>🏠 Beranda <?= $hashtag ? '<span style="color:var(--accent);font-size:15px">#'.htmlspecialchars($hashtag).'</span>' : '' ?></h1>
  <?php if (isLoggedIn()): ?>
    <button class="btn btn-primary btn-sm" data-modal-open="modal-post">+ Post</button>
  <?php endif; ?>
</div>

<!-- Filter Hashtag -->
<form method="GET" action="<?= BASE_URL ?>/index.php" class="filter-bar">
  <input type="text" name="hashtag" class="filter-input"
         placeholder="🔍 Filter hashtag (misal: teknologi)"
         value="<?= htmlspecialchars($hashtag) ?>">
  <button type="submit" class="btn btn-outline btn-sm">Filter</button>
  <?php if ($hashtag): ?>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-ghost btn-sm">✕ Reset</a>
  <?php endif; ?>
</form>

<!-- Composer Post (hanya jika login) -->
<?php if (isLoggedIn()): ?>
<div class="composer">
  <img src="<?= avatarUrl($currentUser['photo'] ?? '') ?>" class="composer-avatar" alt="avatar">
  <div class="composer-body">
    <div class="composer-placeholder" data-modal-open="modal-post">
      Apa yang sedang terjadi?
    </div>
    <div class="composer-actions">
      <button class="composer-icon-btn" data-modal-open="modal-post">
        <span class="icon">🖼️</span> Media
      </button>
      <button class="composer-icon-btn" data-modal-open="modal-post">
        <span class="icon">📎</span> Lampiran
      </button>
      <button class="btn btn-primary btn-sm" style="margin-left:auto" data-modal-open="modal-post">Post</button>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Daftar Post -->
<?php if (empty($posts)): ?>
  <div class="empty-state">
    <div class="empty-icon">📭</div>
    <p><?= $hashtag ? 'Tidak ada postingan dengan hashtag #'.htmlspecialchars($hashtag) : 'Belum ada postingan. Jadilah yang pertama!' ?></p>
  </div>
<?php else: ?>
  <?php foreach ($posts as $post): ?>
  <article class="post-card">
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

      <div class="post-content"><?= linkifyHashtags($post['content']) ?></div>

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

      <div class="post-footer">
        <a href="<?= BASE_URL ?>/pages/post.php?id=<?= $post['id'] ?>" class="post-action comment">
          💬 Komentar
        </a>

        <?php if (isLoggedIn() && $currentUser['id'] == $post['user_id']): ?>
          <a href="<?= BASE_URL ?>/pages/edit_post.php?id=<?= $post['id'] ?>" class="post-action edit">
            ✏️ Edit
          </a>
          <a href="<?= BASE_URL ?>/pages/delete_post.php?id=<?= $post['id'] ?>"
             class="post-action delete"
             data-confirm="Hapus postingan ini?">
            🗑️ Hapus
          </a>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
<?php endif; ?>

<!-- Modal: Buat Postingan Baru -->
<?php if (isLoggedIn()): ?>
<div class="modal-overlay" id="modal-post">
  <div class="modal">
    <div class="modal-header">
      <h2>📝 Buat Postingan</h2>
      <button class="modal-close" data-modal-close="modal-post">✕</button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/pages/create_post.php" enctype="multipart/form-data">
      <div class="form-group">
        <textarea id="post_content" name="content" class="form-control"
                  placeholder="Apa yang sedang terjadi? Gunakan #hashtag"
                  data-maxlength="250" maxlength="250" required rows="4"></textarea>
        <div id="post_content_counter" class="char-counter" style="text-align:right;margin-top:4px"></div>
      </div>
      <div class="form-group">
        <label class="form-label">🖼️ Upload Gambar (opsional)</label>
        <input type="file" name="image" class="form-control"
               accept="image/*" data-preview="post-img-preview">
        <div id="post-img-preview" class="file-preview-wrap"></div>
      </div>
      <div class="form-group">
        <label class="form-label">📎 Upload File (opsional)</label>
        <input type="file" name="file" class="form-control" data-preview="post-file-preview">
        <div id="post-file-preview" class="file-preview-wrap"></div>
      </div>
      <button type="submit" class="btn-post-big">🚀 Posting Sekarang</button>
    </form>
  </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
