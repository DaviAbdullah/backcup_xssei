<?php
/**
 * logout.php
 * Handler logout: menghancurkan sesi user dan redirect ke halaman login.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

//fungsi logoutUser dipanggil untuk menghapus sesi dan redirect
logoutUser();
?>
