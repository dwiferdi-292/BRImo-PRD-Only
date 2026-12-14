<?php
// Koneksi PDO bersama untuk index.php dan api/.
function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }
    $c = require __DIR__ . '/config.php';
    if ($c['driver'] === 'sqlite') {
        $pdo = new PDO('sqlite:' . $c['sqlite_path']);
    } else {
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['database']};charset=utf8mb4";
        $pdo = new PDO($dsn, $c['username'], $c['password']);
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}

function db_driver(): string
{
    return db()->getAttribute(PDO::ATTR_DRIVER_NAME);
}

// Rekening tujuan yang dikenal sistem.
function ambil_rekening(): array
{
    return db()->query('SELECT nomor, nama, bank, jenis, tersimpan FROM rekening ORDER BY urutan, nama')->fetchAll();
}

// Riwayat transaksi, terbaru lebih dulu.
function ambil_transaksi(): array
{
    $rows = db()->query('SELECT ref, nomor_rekening, nama_penerima, bank, jenis, nominal, biaya, keterangan, status, waktu_tampil
                         FROM transaksi ORDER BY dibuat_pada DESC, id DESC')->fetchAll();
    return array_map(fn($r) => [
        'ref'    => $r['ref'],
        'acc'    => $r['nomor_rekening'],
        'name'   => $r['nama_penerima'],
        'bank'   => $r['bank'],
        'type'   => $r['jenis'],
        'amount' => (int) $r['nominal'],
        'fee'    => (int) $r['biaya'],
        'note'   => $r['keterangan'] ?? '',
        'status' => $r['status'],
        'time'   => $r['waktu_tampil'],
    ], $rows);
}
