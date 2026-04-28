<?php
/**
 * profile.php
 * Halaman profil pengguna: menampilkan info user, bio, foto profil,
 * dan semua postingan milik user tersebut.
 * User yang login dapat mengedit profil mereka sendiri.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Ambil ID user dari query string
$profileId = (int)($_GET['id'] ?? 0);
if ($profileId <= 0) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Ambil data profil user yang ditampilkan
$profile = getUserById($profileId);
if (!$profile) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Ambil semua postingan user ini
$userPosts   = getPostsByUser($profileId);
$currentUser = isLoggedIn() ? getCurrentUser() : [];
$isOwner     = isLoggedIn() && $currentUser['id'] == $profileId;
$pageTitle = '@' . $profile['username'];

include __DIR__ . '/../includes/header.php';
?>

<!-- Banner Profil -->
<div class="profile-banner"></div>

<!-- Informasi Profil -->
<div class="profile-info">
  <div class="profile-avatar-wrap">
    <img src="<?= avatarUrl($profile['photo']) ?>" class="profile-avatar" alt="avatar">
  </div>

  <div class="profile-details">
    <div>
      <div class="profile-name"><?= htmlspecialchars($profile['username']) ?></div>
      <div class="profile-handle">@<?= htmlspecialchars($profile['username']) ?></div>
      <?php if (!empty($profile['bio'])): ?>
        <div class="profile-bio"><?= htmlspecialchars($profile['bio']) ?></div>
      <?php endif; ?>
      <div class="profile-joined">📅 Bergabung <?= date('d M Y', strtotime($profile['created_at'])) ?></div>
      <div style="margin-top:8px;color:var(--text-muted);font-size:13px">
        📝 <?= count($userPosts) ?> postingan
      </div>
    </div>
    <?php if ($isOwner): ?>
      <button class="btn btn-outline btn-sm" data-modal-open="modal-edit-profile">
        ✏️ Edit Profil
      </button>
    <?php endif; ?>
  </div>
</div>

<div style="height:1px;background:var(--border)"></div>

<!-- Daftar Postingan User -->
<div class="section-title">Postingan</div>

<?php if (empty($userPosts)): ?>
  <div class="empty-state">
    <div class="empty-icon">📭</div>
    <p>Belum ada postingan.</p>
  </div>
<?php else: ?>
  <?php foreach ($userPosts as $post): ?>
  <article class="post-card">
    <img src="<?= avatarUrl($profile['photo']) ?>" class="post-avatar" alt="avatar">
    <div class="post-body">
      <div class="post-header">
        <span class="post-username"><?= htmlspecialchars($profile['username']) ?></span>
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
        <?php if ($isOwner): ?>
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

<!-- Modal: Edit Profil -->
<?php if ($isOwner): ?>
<div class="modal-overlay" id="modal-edit-profile">
  <div class="modal">
    <div class="modal-header">
      <h2>✏️ Edit Profil</h2>
      <button class="modal-close" data-modal-close="modal-edit-profile">✕</button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/pages/update_profile.php" enctype="multipart/form-data">
      <div class="form-group">
        <label class="form-label">📷 Foto Profil Baru (opsional)</label>
        <input type="file" name="photo" class="form-control"
               accept="image/*" data-preview="profile-img-preview">
        <div id="profile-img-preview" class="file-preview-wrap"></div>
      </div>
      <div class="form-group">
        <label class="form-label" for="bio">Bio</label>
        <textarea id="bio" name="bio" class="form-control"
                  placeholder="Ceritakan sedikit tentang dirimu..." rows="3"
                  maxlength="300"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
      </div>
      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px">
        <button type="button" class="btn btn-ghost" data-modal-close="modal-edit-profile">Batal</button>
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
