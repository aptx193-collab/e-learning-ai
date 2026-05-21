<?php
session_start();
session_destroy();

// Hapus cookie remember me jika ada
if (isset($_COOKIE['user_email'])) {
    setcookie('user_email', '', time() - 3600, "/");
}
if (isset($_COOKIE['user_remember'])) {
    setcookie('user_remember', '', time() - 3600, "/");
}

// Redirect ke halaman login
header('Location: login.php');
exit;