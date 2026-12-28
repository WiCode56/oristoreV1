<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$id = filter_input(INPUT_POST, 'id_user', FILTER_VALIDATE_INT);
$nama = trim((string) ($_POST['nama'] ?? ''));
$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$alamat = trim((string) ($_POST['alamat'] ?? ''));
$notelp = trim((string) ($_POST['notelp'] ?? ''));
$gender = (string) ($_POST['gender'] ?? '');
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
if (!$id || $nama === '' || strlen($nama) > 100 || !$email || strlen($email) > 100 || strlen($alamat) > 100 || strlen($notelp) > 20 || !in_array($gender, ['Laki-laki','Perempuan','Other'], true) || $username === '' || strlen($username) > 50 || ($password !== '' && strlen($password) < 12)) { http_response_code(422); exit('Data pengguna tidak valid.'); }
if ($password === '') {
    $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama=?, email=?, alamat=?, notelp=?, gender=?, username=? WHERE id_user=? AND role='user'");
    mysqli_stmt_bind_param($stmt, 'ssssssi', $nama, $email, $alamat, $notelp, $gender, $username, $id);
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($koneksi, "UPDATE user SET nama=?, email=?, alamat=?, notelp=?, gender=?, username=?, password=? WHERE id_user=? AND role='user'");
    mysqli_stmt_bind_param($stmt, 'sssssssi', $nama, $email, $alamat, $notelp, $gender, $username, $hash, $id);
}
mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
header('Location: ../index?halaman=datauser'); exit;
