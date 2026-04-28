<?php
/**
 * footer.php
 * Komponen footer umum: penutup layout, panel kanan trending hashtag, mobile nav, dan script JS.
 * Di-include di setiap halaman setelah konten utama.
 */
?>
  </main>
  <!-- ═══ End Konten Utama ═══ -->

  <!-- ═══ Panel Kanan ═══ -->
  <aside class="right-panel">
    <div class="panel-card">
      <h3>🔥 Trending Hashtag</h3>
      <?php if (!empty($trending)): ?>
        <?php foreach ($trending as $tag => $cnt): ?>
          <a href="<?= BASE_URL ?>/index.php?hashtag=<?= urlencode($tag) ?>" class="trending-tag" style="text-decoration:none;color:inherit">
            <span class="tag-name">#<?= htmlspecialchars($tag) ?></span>
            <span class="tag-count"><?= $cnt ?> post</span>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="color:var(--text-muted);font-size:13px">Belum ada trending.</p>
      <?php endif; ?>
    </div>

    <?php if (!isLoggedIn()): ?>
    <div class="panel-card">
      <h3>✨ Bergabung Sekarang</h3>
      <p style="font-size:13px;color:var(--text-muted);margin-bottom:12px">Daftar untuk membuat postingan dan berinteraksi.</p>
      <a href="<?= BASE_URL ?>/pages/register.php" class="btn btn-primary btn-full">Daftar Gratis</a>
      <a href="<?= BASE_URL ?>/pages/login.php"    class="btn btn-ghost btn-full" style="margin-top:8px">Masuk</a>
    </div>
    <?php endif; ?>
  </aside>
  <!-- ═══ End Panel Kanan ═══ -->

</div><!-- end .app-wrapper -->

<!-- ═══ Mobile Bottom Nav ═══ -->
<nav class="mobile-nav">
  <a href="<?= BASE_URL ?>/index.php" class="mobile-nav-item">
    <span class="icon">🏠</span><span>Home</span>
  </a>
  <?php if (isLoggedIn()): ?>
    <a href="<?= BASE_URL ?>/pages/profile.php?id=<?= $currentUser['id'] ?>" class="mobile-nav-item">
      <span class="icon">👤</span><span>Profil</span>
    </a>
    <a href="<?= BASE_URL ?>/pages/logout.php" class="mobile-nav-item">
      <span class="icon">🚪</span><span>Keluar</span>
    </a>
  <?php else: ?>
    <a href="<?= BASE_URL ?>/pages/login.php" class="mobile-nav-item">
      <span class="icon">🔑</span><span>Masuk</span>
    </a>
  <?php endif; ?>
</nav>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
