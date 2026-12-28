<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$id = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
$kategori = trim((string) ($_POST['kategori'] ?? ''));
if (!$id || $id < 1 || $kategori === '' || strlen($kategori) > 30) { http_response_code(422); exit('Kategori tidak valid.'); }
$stmt = mysqli_prepare($koneksi, 'INSERT INTO kategori (id_kategori, kategori) VALUES (?, ?)');
mysqli_stmt_bind_param($stmt, 'is', $id, $kategori);
if (!mysqli_stmt_execute($stmt)) { mysqli_stmt_close($stmt); http_response_code(409); exit('Kategori tidak dapat disimpan.'); }
mysqli_stmt_close($stmt);
header('Location: ../index?halaman=dataproduk'); exit;
