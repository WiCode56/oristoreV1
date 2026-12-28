<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$nama = trim((string) ($_POST['namaproduct'] ?? ''));
$merk = trim((string) ($_POST['merk'] ?? ''));
$harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_FLOAT);
$idKategori = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
$deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
$stok = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);
if ($nama === '' || strlen($nama) > 80 || $merk === '' || strlen($merk) > 20 || $harga === false || $harga < 0 || !$idKategori || $idKategori < 1 || strlen($deskripsi) > 5000 || $stok === false || $stok < 0) { http_response_code(422); exit('Data produk tidak valid.'); }
$file = $_FILES['gambar'] ?? null;
$mimeMap = ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/gif' => '.gif'];
if (!$file || $file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) { http_response_code(422); exit('Pilih gambar maksimal 5 MB.'); }
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
if (!isset($mimeMap[$mime]) || @getimagesize($file['tmp_name']) === false) { http_response_code(415); exit('Format gambar tidak didukung.'); }
$filename = bin2hex(random_bytes(16)) . $mimeMap[$mime];
$uploadDir = __DIR__ . '/../../../produk/';
if (!is_dir($uploadDir) || !move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) { http_response_code(500); exit('Upload gambar gagal.'); }
$stmt = mysqli_prepare($koneksi, 'INSERT INTO produk (namaproduct, merk, harga, id_kategori, deskripsi, stok, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssdisis', $nama, $merk, $harga, $idKategori, $deskripsi, $stok, $filename);
if (!mysqli_stmt_execute($stmt)) { @unlink($uploadDir . $filename); mysqli_stmt_close($stmt); http_response_code(500); exit('Produk tidak dapat disimpan.'); }
mysqli_stmt_close($stmt);
header('Location: ../index?halaman=dataproduk'); exit;
