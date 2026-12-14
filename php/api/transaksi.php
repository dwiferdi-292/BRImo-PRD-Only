<?php
// API transaksi.
// GET  : daftar riwayat transaksi (JSON).
// POST : simpan transaksi baru, atau perbarui status jika nomor referensi sudah ada.
require __DIR__ . '/../db.php';
header('Content-Type: application/json; charset=utf-8');

function balas(int $kode, array $isi): void
{
    http_response_code($kode);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        balas(200, ['data' => ambil_transaksi()]);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        balas(405, ['error' => 'Metode tidak didukung.']);
    }

    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in)) {
        balas(400, ['error' => 'Data tidak valid.']);
    }

    $ref    = (string) ($in['ref'] ?? '');
    $acc    = preg_replace('/\D/', '', (string) ($in['acc'] ?? ''));
    $name   = trim((string) ($in['name'] ?? ''));
    $bank   = trim((string) ($in['bank'] ?? ''));
    $type   = ($in['type'] ?? '') === 'bank' || ($bank !== '' && $bank !== 'Bank BRI') ? 'bank' : 'bri';
    $amount = (int) ($in['amount'] ?? 0);
    $fee    = (int) ($in['fee'] ?? ($type === 'bri' ? 0 : 2500));
    $note   = mb_substr(trim((string) ($in['note'] ?? '')), 0, 40);
    $status = (string) ($in['status'] ?? '');
    $time   = mb_substr(trim((string) ($in['time'] ?? '')), 0, 40);

    $salah = [];
    if (!preg_match('/^[A-Z]{3}-\d{10}$/', $ref)) $salah[] = 'nomor referensi';
    if (strlen($acc) < 10 || strlen($acc) > 16)    $salah[] = 'nomor rekening';
    if ($name === '' || $bank === '')              $salah[] = 'nama atau bank penerima';
    if ($amount < 10000)                           $salah[] = 'nominal (minimal Rp 10.000)';
    if (!in_array($status, ['Berhasil', 'Diproses'], true)) $salah[] = 'status';
    if ($salah) {
        balas(422, ['error' => 'Data tidak valid: ' . implode(', ', $salah) . '.']);
    }

    $pdo = db();
    $cek = $pdo->prepare('SELECT id FROM transaksi WHERE ref = ?');
    $cek->execute([$ref]);
    if ($cek->fetch()) {
        $upd = $pdo->prepare('UPDATE transaksi SET status = ? WHERE ref = ?');
        $upd->execute([$status, $ref]);
        balas(200, ['ok' => true, 'aksi' => 'status diperbarui', 'ref' => $ref, 'status' => $status]);
    }

    $ins = $pdo->prepare('INSERT INTO transaksi
        (ref, nomor_rekening, nama_penerima, bank, jenis, nominal, biaya, keterangan, status, waktu_tampil)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $ins->execute([$ref, $acc, $name, $bank, $type, $amount, $fee, $note, $status, $time]);
    balas(201, ['ok' => true, 'aksi' => 'transaksi disimpan', 'ref' => $ref, 'status' => $status]);
} catch (Throwable $e) {
    balas(500, ['error' => 'Gagal mengakses database. Periksa config.php dan pastikan database sudah diimpor.']);
}
