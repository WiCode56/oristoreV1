<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit('Method tidak diizinkan.');
}
oristore_require_post_csrf();

$nama = trim((string) ($_POST['nama'] ?? ''));
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$alamat = trim((string) ($_POST['alamat'] ?? ''));
$notelp = trim((string) ($_POST['notelp'] ?? ''));
$gender = trim((string) ($_POST['gender'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
if ($nama === '' || strlen($nama) > 100 || !$email || strlen($email) > 100 || $username === '' || strlen($username) > 50 || strlen($alamat) > 100 || strlen($notelp) > 20 || !in_array($gender, ['Laki-laki', 'Perempuan', 'Other'], true) || strlen($password) < 12 || strlen($password) > 1024) {
    http_response_code(422);
    exit('Data tidak valid. Pastikan password minimal 12 karakter.');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'user';
$stmt = mysqli_prepare($koneksi, 'INSERT INTO user (nama, email, alamat, notelp, gender, username, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssssssss', $nama, $email, $alamat, $notelp, $gender, $username, $hash, $role);
if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    http_response_code(409);
    exit('Akun tidak dapat dibuat. Username atau email mungkin sudah digunakan.');
}
mysqli_stmt_close($stmt);
header('Location: ../register?pesan=berhasil');
exit;
