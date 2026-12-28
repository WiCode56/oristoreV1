<?php

$dbHost = getenv('ORISTORE_DB_HOST');
$dbUser = getenv('ORISTORE_DB_USER');
$dbPass = getenv('ORISTORE_DB_PASSWORD');
$dbName = getenv('ORISTORE_DB_NAME');

if ($dbHost === false || $dbHost === '' || $dbUser === false || $dbUser === '' || $dbPass === false || $dbPass === '' || $dbName === false || $dbName === '') {
    error_log('OriStore database environment variables are incomplete.');
    http_response_code(503);
    exit('Layanan database sementara tidak tersedia.');
}

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName);
if (!$koneksi) {
    error_log('OriStore database connection failed: ' . mysqli_connect_error());
    http_response_code(503);
    exit('Layanan database sementara tidak tersedia.');
}
mysqli_set_charset($koneksi, 'utf8mb4');