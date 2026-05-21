<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = null;
try {
    $pdo = new PDO(
        "mysql:host=sql309.infinityfree.com;dbname=if0_41792475_elearning_ai_final",
        "if0_41792475",
        "IQuYK1pZUwO"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    error_log("DB Gagal: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}