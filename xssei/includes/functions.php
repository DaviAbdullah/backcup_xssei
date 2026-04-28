<?php
/**
 * functions.php
 * Kumpulan fungsi pembantu global untuk postingan, komentar, upload file, dan hashtag.
 */

require_once __DIR__ . '/config.php';

// ─────────────────────────────────────────────────────────────────────────────
// FUNGSI POSTINGAN
// ─────────────────────────────────────────────────────────────────────────────

//fungsi untuk mengambil semua postingan diurutkan dari yang terbaru, dengan filter hashtag opsional
function getAllPosts(string $hashtag = ''): array {
    $conn = getConnection();
    if ($hashtag !== '') {
        $like  = '%#' . $conn->real_escape_string(ltrim($hashtag, '#')) . '%';
        $stmt  = $conn->prepare(
            "SELECT p.*, u.username, u.photo
             FROM posts p
             JOIN users u ON p.user_id = u.id
             WHERE p.content LIKE ?
             ORDER BY p.created_at DESC"
        );
        $stmt->bind_param('s', $like);
    } else {
        $stmt = $conn->prepare(
            "SELECT p.*, u.username, u.photo
             FROM posts p
             JOIN users u ON p.user_id = u.id
             ORDER BY p.created_at DESC"
        );
    }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $rows;
}

//fungsi untuk mengambil satu postingan berdasarkan ID beserta data username pemiliknya
function getPostById(int $id): ?array {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "SELECT p.*, u.username, u.photo
         FROM posts p
         JOIN users u ON p.user_id = u.id
         WHERE p.id = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row ?: null;
}

//fungsi untuk mengambil semua postingan milik seorang user berdasarkan user_id
function getPostsByUser(int $userId): array {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "SELECT p.*, u.username, u.photo
         FROM posts p
         JOIN users u ON p.user_id = u.id
         WHERE p.user_id = ?
         ORDER BY p.created_at DESC"
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $rows;
}

//fungsi untuk membuat postingan baru dan menyimpannya ke database
function createPost(int $userId, string $content, string $image = '', string $file = ''): bool {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "INSERT INTO posts (user_id, content, image, file) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param('isss', $userId, $content, $image, $file);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

//fungsi untuk memperbarui konten postingan yang dimiliki oleh user tertentu
function updatePost(int $postId, int $userId, string $content): bool {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "UPDATE posts SET content = ? WHERE id = ? AND user_id = ?"
    );
    $stmt->bind_param('sii', $content, $postId, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

//fungsi untuk menghapus postingan beserta file lampirannya dari server dan database
function deletePost(int $postId, int $userId): bool {
    $post = getPostById($postId);
    if (!$post || $post['user_id'] !== $userId) return false;
    // Hapus file terkait dari server
    if (!empty($post['image'])) @unlink(UPLOAD_POST . $post['image']);
    if (!empty($post['file']))  @unlink(UPLOAD_POST . $post['file']);
    $conn = getConnection();
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $postId, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

// ─────────────────────────────────────────────────────────────────────────────
// FUNGSI KOMENTAR
// ─────────────────────────────────────────────────────────────────────────────

//fungsi untuk mengambil semua komentar pada satu postingan diurutkan dari yang terbaru
function getCommentsByPost(int $postId): array {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "SELECT c.*, u.username, u.photo
         FROM comments c
         JOIN users u ON c.user_id = u.id
         WHERE c.post_id = ?
         ORDER BY c.created_at DESC"
    );
    $stmt->bind_param('i', $postId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $rows;
}

//fungsi untuk mengambil satu komentar berdasarkan ID
function getCommentById(int $id): ?array {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT * FROM comments WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row ?: null;
}

//fungsi untuk membuat komentar baru pada suatu postingan
function createComment(int $postId, int $userId, string $content, string $image = '', string $file = ''): bool {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "INSERT INTO comments (post_id, user_id, content, image, file) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('iisss', $postId, $userId, $content, $image, $file);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

//fungsi untuk memperbarui konten komentar yang dimiliki oleh user tertentu
function updateComment(int $commentId, int $userId, string $content): bool {
    $conn = getConnection();
    $stmt = $conn->prepare(
        "UPDATE comments SET content = ? WHERE id = ? AND user_id = ?"
    );
    $stmt->bind_param('sii', $content, $commentId, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

//fungsi untuk menghapus komentar beserta file lampirannya dari server dan database
function deleteComment(int $commentId, int $userId): bool {
    $c = getCommentById($commentId);
    if (!$c || $c['user_id'] !== $userId) return false;
    if (!empty($c['image'])) @unlink(UPLOAD_POST . $c['image']);
    if (!empty($c['file']))  @unlink(UPLOAD_POST . $c['file']);
    $conn = getConnection();
    $stmt = $conn->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $commentId, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

// ─────────────────────────────────────────────────────────────────────────────
// FUNGSI PROFIL USER
// ─────────────────────────────────────────────────────────────────────────────

//fungsi untuk mengambil data profil lengkap user berdasarkan ID
function getUserById(int $id): ?array {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id, username, email, bio, photo, created_at FROM users WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $row ?: null;
}

//fungsi untuk memperbarui bio dan foto profil user di database
function updateProfile(int $userId, string $bio, string $photo = ''): bool {
    $conn = getConnection();
    if ($photo !== '') {
        $stmt = $conn->prepare("UPDATE users SET bio = ?, photo = ? WHERE id = ?");
        $stmt->bind_param('ssi', $bio, $photo, $userId);
    } else {
        $stmt = $conn->prepare("UPDATE users SET bio = ? WHERE id = ?");
        $stmt->bind_param('si', $bio, $userId);
    }
    $ok = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $ok;
}

// ─────────────────────────────────────────────────────────────────────────────
// FUNGSI UPLOAD FILE
// ─────────────────────────────────────────────────────────────────────────────

//fungsi untuk memproses upload gambar ke folder posts dan mengembalikan nama file yang disimpan
function uploadImage(array $file, string $dir): string {
    if (empty($file['name'])) return '';
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMG_EXT, true)) return '';
    if ($file['size'] > MAX_FILE_SIZE) return '';
    $name = uniqid('img_', true) . '.' . $ext;
    move_uploaded_file($file['tmp_name'], $dir . $name);
    return $name;
}

//fungsi untuk memproses upload file lampiran ke folder posts dan mengembalikan nama file yang disimpan
function uploadFile(array $file, string $dir): string {
    if (empty($file['name'])) return '';
    if ($file['size'] > MAX_FILE_SIZE) return '';
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $name = uniqid('file_', true) . '.' . $ext;
    move_uploaded_file($file['tmp_name'], $dir . $name);
    return $name;
}

// ─────────────────────────────────────────────────────────────────────────────
// FUNGSI UTILITAS
// ─────────────────────────────────────────────────────────────────────────────

//fungsi untuk mengonversi hashtag di dalam teks menjadi link HTML yang bisa diklik
function linkifyHashtags(string $text): string {
    return preg_replace(
        '/#(\w+)/u',
        '<a href="' . BASE_URL . '/index.php?hashtag=$1" class="hashtag">#$1</a>',
        htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
    );
}

//fungsi untuk memformat tanggal ke format yang mudah dibaca manusia
//fungsi untuk memformat tanggal ke format yang mudah dibaca manusia (time ago)
function timeAgo(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 5)      return 'Baru saja';
    if ($diff < 60)     return $diff . ' dtk lalu';
    if ($diff < 3600)   return floor($diff / 60) . ' mnt lalu';
    if ($diff < 86400)  return floor($diff / 3600) . ' jam lalu';
    if ($diff < 604800) return floor($diff / 86400) . ' hari lalu';
    return date('d M Y', strtotime($datetime));
}

//fungsi untuk menampilkan URL foto profil user, mengembalikan default jika kosong
function avatarUrl(string $photo): string {
    if (empty($photo)) return BASE_URL . '/assets/images/default_avatar.svg';
    return BASE_URL . '/uploads/profiles/' . $photo;
}

//fungsi untuk mengekstrak semua hashtag unik dari teks dan mengembalikan sebagai array
function extractHashtags(string $text): array {
    preg_match_all('/#(\w+)/u', $text, $m);
    return array_unique($m[1] ?? []);
}

//fungsi untuk mengambil 10 hashtag paling sering digunakan dari semua postingan
function getTrendingHashtags(): array {
    $conn  = getConnection();
    $posts = $conn->query("SELECT content FROM posts")->fetch_all(MYSQLI_ASSOC);
    $conn->close();
    $count = [];
    foreach ($posts as $p) {
        foreach (extractHashtags($p['content']) as $tag) {
            $count[$tag] = ($count[$tag] ?? 0) + 1;
        }
    }
    arsort($count);
    return array_slice($count, 0, 10, true);
}

//fungsi untuk membersihkan dan memvalidasi input string dari pengguna
function sanitize(string $input): string {
    return trim(strip_tags($input));
}

//fungsi untuk menyimpan pesan flash ke sesi yang akan ditampilkan sekali
function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

//fungsi untuk mengambil dan menghapus pesan flash dari sesi
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/**
 * UTILITY DEBUGGING
 */

//fungsi untuk mencatat log debug ke file debug.log di root project
function debugLog($message, $data = null): void {
    $logFile = __DIR__ . '/../debug.log';
    $timestamp = date('Y-m-d H:i:s');
    $output = "[$timestamp] " . strtoupper($message);
    if ($data !== null) {
        $output .= " | Data: " . (is_array($data) || is_object($data) ? json_encode($data) : $data);
    }
    file_put_contents($logFile, $output . PHP_EOL, FILE_APPEND);
}
?>
