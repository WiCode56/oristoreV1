<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$id = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(422); exit('ID kategori tidak valid.'); }
$stmt = mysqli_prepare($koneksi, 'DELETE FROM kategori WHERE id_kategori=?');
mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
header('Location: ../index?halaman=dataproduk'); exit;
