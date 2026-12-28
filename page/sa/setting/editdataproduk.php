<?php
require_once __DIR__ . '/../../../config/security.php';
oristore_require_roles(['admin', 'superadmin']);
oristore_require_post_csrf();
require_once __DIR__ . '/../../../config/koneksi.php';
$id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
$nama = trim((string) ($_POST['namaproduct'] ?? ''));
$merk = trim((string) ($_POST['merk'] ?? ''));
$harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_FLOAT);
$idKategori = filter_input(INPUT_POST, 'id_kategori', FILTER_VALIDATE_INT);
$deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
$stok = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);
if (!$id || $nama === '' || strlen($nama) > 80 || $merk === '' || strlen($merk) > 20 || $harga === false || $harga < 0 || !$idKategori || $idKategori < 1 || strlen($deskripsi) > 5000 || $stok === false || $stok < 0) { http_response_code(422); exit('Data produk tidak valid.'); }
$oldStmt = mysqli_prepare($koneksi, 'SELECT gambar FROM produk WHERE id_produk=?');
mysqli_stmt_bind_param($oldStmt, 'i', $id); mysqli_stmt_execute($oldStmt);
$old = mysqli_fetch_assoc(mysqli_stmt_get_result($oldStmt)); mysqli_stmt_close($oldStmt);
if (!$old) { http_response_code(404); exit('Produk tidak ditemukan.'); }
$filename = $old['gambar'];
$file = $_FILES['gambar'] ?? null;
if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) { http_response_code(422); exit('Gambar maksimal 5 MB.'); }
    $mimeMap = ['image/jpeg'=>'.jpg','image/png'=>'.png','image/gif'=>'.gif'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($mimeMap[$mime]) || @getimagesize($file['tmp_name']) === false) { http_response_code(415); exit('Format gambar tidak didukung.'); }
    $filename = bin2hex(random_bytes(16)) . $mimeMap[$mime];
    $uploadDir = __DIR__ . '/../../../produk/';
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) { http_response_code(500); exit('Upload gambar gagal.'); }
}
$stmt = mysqli_prepare($koneksi, 'UPDATE produk SET namaproduct=?, merk=?, harga=?, gambar=?, id_kategori=?, deskripsi=?, stok=? WHERE id_produk=?');
mysqli_stmt_bind_param($stmt, 'ssdsisii', $nama, $merk, $harga, $filename, $idKategori, $deskripsi, $stok, $id);

if (!mysqli_stmt_execute($stmt)) { mysqli_stmt_close($stmt); http_response_code(500); exit('Produk tidak dapat diperbarui.'); }
mysqli_stmt_close($stmt);
header('Location: ../index?halaman=dataproduk'); exit;
