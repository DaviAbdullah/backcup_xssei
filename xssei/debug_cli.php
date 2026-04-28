<?php
/**
 * debug_cli.php
 * Script khusus untuk debugging database via Command Line.
 * Jalankan: php debug_cli.php
 */
require_once 'includes/config.php';

$conn = getConnection();

function showTableCli($conn, $tableName, $columns) {
    echo "\n--- TABEL: " . strtoupper($tableName) . " ---\n";
    $cols = implode(", ", $columns);
    $result = $conn->query("SELECT $cols FROM $tableName ORDER BY id DESC LIMIT 10");
    
    if (!$result) {
        echo "Error: " . $conn->error . "\n";
        return;
    }

    if ($result->num_rows === 0) {
        echo "[Data Kosong]\n";
        return;
    }

    // Print headers
    foreach ($columns as $col) printf("%-15s ", substr($col, 0, 14));
    echo "\n" . str_repeat("-", count($columns) * 16) . "\n";

    // Print rows
    while ($row = $result->fetch_assoc()) {
        foreach ($row as $val) {
            $display = (string)$val;
            if (strlen($display) > 14) $display = substr($display, 0, 11) . "...";
            printf("%-15s ", $display);
        }
        echo "\n";
    }
}

echo "========================================\n";
echo "       XSSEI DATABASE DEBUGGER CLI      \n";
echo "========================================\n";

showTableCli($conn, 'users', ['id', 'username', 'email', 'created_at']);
showTableCli($conn, 'posts', ['id', 'user_id', 'content', 'created_at']);
showTableCli($conn, 'comments', ['id', 'post_id', 'user_id', 'content']);

echo "\n========================================\n";
$conn->close();
