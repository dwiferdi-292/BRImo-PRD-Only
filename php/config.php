<?php
// Konfigurasi koneksi database.
// Default: MySQL/MariaDB dari XAMPP (user root, tanpa password).
// Ubah nilai di bawah jika pengaturan MySQL Anda berbeda.
return [
    'driver'   => getenv('DB_DRIVER') ?: 'mysql',   // 'mysql' atau 'sqlite'
    'host'     => getenv('DB_HOST') ?: '127.0.0.1',
    'port'     => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_NAME') ?: 'brimo_transfer',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    // Dipakai hanya jika driver = sqlite (untuk uji cepat tanpa MySQL).
    'sqlite_path' => getenv('DB_SQLITE') ?: __DIR__ . '/database/brimo_transfer.sqlite',
];
