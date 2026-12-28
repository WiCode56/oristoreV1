<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$id = filter_input(INPUT_POST, 'id_user', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(422); exit('ID pengguna tidak valid.'); }
$stmt = mysqli_prepare($koneksi, "DELETE FROM user WHERE id_user=? AND role='user'");
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
header('Location: ../index?halaman=datauser'); exit;
