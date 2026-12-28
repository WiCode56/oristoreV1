<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$nama = trim((string) ($_POST['nama'] ?? ''));
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$alamat = trim((string) ($_POST['alamat'] ?? ''));
$notelp = trim((string) ($_POST['notelp'] ?? ''));
$gender = (string) ($_POST['gender'] ?? '');
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
if ($nama === '' || strlen($nama) > 100 || !$email || strlen($email) > 100 || strlen($alamat) > 100 || strlen($notelp) > 20 || !in_array($gender, ['Laki-laki', 'Perempuan', 'Other'], true) || $username === '' || strlen($username) > 50 || strlen($password) < 12 || strlen($password) > 1024) { http_response_code(422); exit('Data pengguna tidak valid.'); }
$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'user';
$stmt = mysqli_prepare($koneksi, 'INSERT INTO user (nama,email,alamat,notelp,gender,username,password,role) VALUES (?,?,?,?,?,?,?,?)');
mysqli_stmt_bind_param($stmt, 'ssssssss', $nama, $email, $alamat, $notelp, $gender, $username, $hash, $role);
if (!mysqli_stmt_execute($stmt)) { mysqli_stmt_close($stmt); http_response_code(409); exit('Username atau email sudah digunakan.'); }
mysqli_stmt_close($stmt);
header('Location: ../index?halaman=datauser'); exit;
