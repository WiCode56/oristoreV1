<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}
oristore_require_post_csrf();

$pruneStmt = mysqli_prepare($koneksi, 'DELETE FROM auth_attempts WHERE attempted_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
if ($pruneStmt) {
    mysqli_stmt_execute($pruneStmt);
    mysqli_stmt_close($pruneStmt);
}
$attemptKey = hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? ''), $dbPass);
$limitStmt = mysqli_prepare($koneksi, 'SELECT COUNT(*) AS attempts FROM auth_attempts WHERE ip_hash = ? AND attempted_at >= UTC_TIMESTAMP() - INTERVAL 15 MINUTE');
if (!$limitStmt) {
    http_response_code(503);
    exit('Layanan autentikasi sementara tidak tersedia.');
}
mysqli_stmt_bind_param($limitStmt, 's', $attemptKey);
mysqli_stmt_execute($limitStmt);
$attempts = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($limitStmt))['attempts'] ?? 0);
mysqli_stmt_close($limitStmt);
if ($attempts >= 10) {
    http_response_code(429);
    header('Retry-After: 900');
    exit('Terlalu banyak percobaan login. Coba lagi dalam 15 menit.');
}
$recordFailure = static function () use ($koneksi, $attemptKey): void {
    $stmt = mysqli_prepare($koneksi, 'INSERT INTO auth_attempts (ip_hash, attempted_at) VALUES (?, UTC_TIMESTAMP())');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $attemptKey);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
};

$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
if ($username === '' || $password === '' || strlen($username) > 100 || strlen($password) > 1024) {
    $recordFailure();
    header('Location: ../login?auth=0');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'SELECT id_user, username, password, role FROM user WHERE BINARY username = ? LIMIT 1');
if (!$stmt) {
    http_response_code(503);
    exit('Layanan autentikasi sementara tidak tersedia.');
}
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    $recordFailure();
    header('Location: ../login?auth=0');
    exit;
}

$stored = (string) $data['password'];
if (!password_verify($password, $stored)) {
    $recordFailure();
    header('Location: ../login?auth=0');
    exit;
}

$role = (string) $data['role'];
if (!in_array($role, ['superadmin', 'admin', 'user'], true)) {
    $recordFailure();
    header('Location: ../login?auth=0');
    exit;
}
$clearAttempts = mysqli_prepare($koneksi, 'DELETE FROM auth_attempts WHERE ip_hash = ?');
if ($clearAttempts) {
    mysqli_stmt_bind_param($clearAttempts, 's', $attemptKey);
    mysqli_stmt_execute($clearAttempts);
    mysqli_stmt_close($clearAttempts);
}
session_regenerate_id(true);
$_SESSION['auth'] = true;
$_SESSION['username'] = (string) $data['username'];
$_SESSION['role'] = $role;
$_SESSION['_csrf'] = bin2hex(random_bytes(32));
header('Location: ' . ($role === 'user' ? '../page/user' : '../page/sa'));
exit;