<?php
/**
 * debug_db.php
 * Script utilitas untuk melihat isi database secara cepat di browser.
 * HAPUS FILE INI SEBELUM PRODUCTION!
 */
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Proteksi sederhana: Hanya tampilkan jika sudah login (opsional)
// if (!isLoggedIn()) die('Akses ditolak.');

$conn = getConnection();

function dumpTable($conn, $tableName) {
    echo "<h3>Tabel: $tableName</h3>";
    $result = $conn->query("SELECT * FROM $tableName");
    if (!$result) {
        echo "Error: " . $conn->error;
        return;
    }
    
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse;width:100%;font-family:sans-serif;font-size:13px;'>";
    $fields = $result->fetch_fields();
    echo "<tr style='background:#eee'>";
    foreach ($fields as $field) echo "<th>{$field->name}</th>";
    echo "</tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $val) {
            echo "<td>" . ($val === null ? '<i>NULL</i>' : htmlspecialchars($val)) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table><br>";
}

echo "<html><body style='padding:20px'>";
echo "<h1>🛠️ Database Debugger</h1>";
echo "<p>Menampilkan data mentah dari database <b>" . DB_NAME . "</b></p>";

dumpTable($conn, 'users');
dumpTable($conn, 'posts');
dumpTable($conn, 'comments');

echo "</body></html>";
$conn->close();
