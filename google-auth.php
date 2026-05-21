<?php
// Aktifkan error logging (jangan tampilkan ke layar)
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log'); // simpan di folder yang sama

require_once 'config.php';

$clientId     = getenv("GOOGLE_CLIENT_ID");
$clientSecret = getenv("GOOGLE_CLIENT_SECRET");
$redirectUri  = getenv("GOOGLE_REDIRECT_URI");

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // 1. Tukar authorization code dengan access token (gunakan curl)
    $tokenUrl = 'https://oauth2.googleapis.com/token';
    $postFields = http_build_query([
        'code'          => $code,
        'client_id'     => $clientId,
        'client_secret' => $clientSecret,
        'redirect_uri'  => $redirectUri,
        'grant_type'    => 'authorization_code'
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $tokenUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    $tokenResponse = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        error_log("Google Token Error: " . $curlError);
        header('Location: login.php?error=google_token');
        exit;
    }

    $tokenData = json_decode($tokenResponse, true);

    if (!isset($tokenData['access_token'])) {
        error_log("Google Token Response: " . $tokenResponse);
        header('Location: login.php?error=google_token');
        exit;
    }

    $accessToken = $tokenData['access_token'];

    // 2. Ambil data pengguna dari Google (gunakan curl, bukan file_get_contents)
    $userInfoUrl = 'https://www.googleapis.com/oauth2/v2/userinfo';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $userInfoUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $userInfoResponse = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        error_log("Google UserInfo Error: " . $curlError);
        header('Location: login.php?error=google_info');
        exit;
    }

    $userInfo = json_decode($userInfoResponse, true);

    if (!$userInfo || !isset($userInfo['email'])) {
        error_log("Google UserInfo Response: " . $userInfoResponse);
        header('Location: login.php?error=google_info');
        exit;
    }

    $googleId = $userInfo['id'];
    $email    = $userInfo['email'];
    $nama     = $userInfo['name'] ?? 'Pengguna Google';

    // 3. Cek / daftarkan user di database
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                if (empty($user['google_id'])) {
                    $stmt = $pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?");
                    $stmt->execute([$googleId, $user['id']]);
                }
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'] ?? $nama;
                $_SESSION['email']   = $email;
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (email, nama, google_id, username) VALUES (?, ?, ?, ?)");
                $username = explode('@', $email)[0];
                $stmt->execute([$email, $nama, $googleId, $username]);
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['nama']    = $nama;
                $_SESSION['email']   = $email;
            }
        } catch (Exception $e) {
            error_log("Database Error: " . $e->getMessage());
            // Lanjut tanpa database
            $_SESSION['user_id'] = 0;
            $_SESSION['nama']    = $nama;
            $_SESSION['email']   = $email;
        }
    } else {
        $_SESSION['user_id'] = 0;
        $_SESSION['nama']    = $nama;
        $_SESSION['email']   = $email;
    }

    // Bersihkan buffer dan redirect
    if (ob_get_length()) ob_end_clean();
    session_write_close();
    header('Location: index.php');
    exit;
}

// Jika tidak ada kode, kembali ke login
header('Location: login.php');
exit;