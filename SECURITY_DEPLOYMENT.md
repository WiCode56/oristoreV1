# OriStore: setup keamanan deployment

## Konfigurasi database

Aplikasi membaca konfigurasi dari environment dan sengaja tidak memiliki fallback ke akun MySQL `root` atau password kosong. Set variabel ini di konfigurasi service/web server, di luar document root dan repository:

- `ORISTORE_DB_HOST`
- `ORISTORE_DB_USER`
- `ORISTORE_DB_PASSWORD`
- `ORISTORE_DB_NAME`

Gunakan user database khusus OriStore dengan hak hanya pada database aplikasi. Jangan commit nilai rahasia.

## Database dan akun

Untuk database lama, jalankan `security_migration.sql` (memperbesar kolom password dan membuat tabel pembatas percobaan login). Login MD5 lama sudah dinonaktifkan. Reset password setiap akun yang masih memakai hash MD5 sebelum deploy; buat hash dengan PHP CLI:

```sh
php -r "$p=readline('Password baru (minimal 12 karakter): '); if(strlen($p)<12){fwrite(STDERR, 'Password terlalu pendek'.PHP_EOL); exit(1);} echo password_hash($p, PASSWORD_DEFAULT), PHP_EOL;"
```

Simpan hash hasilnya ke kolom `user.password` untuk akun yang sesuai. Untuk instalasi baru, `oristore.sql` tidak lagi membuat akun demo. Buat akun superadmin dengan hash dari perintah di atas, lalu masukkan menggunakan SQL lokal yang hanya dijalankan oleh administrator database; isi kolom role dengan `superadmin`. Jangan gunakan password demo atau menaruh password plaintext di SQL.

## Web server

`.htaccess` memblokir dot paths bila Apache mengaktifkan `mod_rewrite` dan mengizinkan aturan override. Nginx tidak membaca `.htaccess`; tambahkan aturan setara di konfigurasi Nginx. Pastikan `.git` dan file konfigurasi deployment tidak berada di document root yang dapat diunduh.