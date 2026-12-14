<?php
// Versi PHP + MySQL dari aplikasi Eksperimen A (PRD Only).
// Tampilan tetap memakai ../src/index.html. Data rekening dan riwayat diambil dari database,
// dan setiap transaksi baru disimpan lewat api/transaksi.php.
require __DIR__ . '/db.php';

try {
    $akun = [];
    foreach (ambil_rekening() as $r) {
        $akun[$r['nomor']] = ['name' => $r['nama'], 'bank' => $r['bank']];
    }
    $riwayat = ambil_transaksi();
} catch (Throwable $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config.php dan pastikan database/brimo_transfer.sql sudah diimpor. Detail: '
        . htmlspecialchars($e->getMessage()));
}

$html = file_get_contents(__DIR__ . '/../src/index.html');

$ganti = [
    '/const ACCOUNTS=\{.*?\};/s'          => 'const ACCOUNTS=window.__DB.accounts;',
    '/let HIST=\[.*?\}\];/s'              => 'let HIST=window.__DB.history;',
    "/HIST\\.unshift\\(cur\\);/"          => 'HIST.unshift(cur);__save(cur);',
    "/cur\\.status='Berhasil';go\\('hasil'\\)/" => "cur.status='Berhasil';__save(cur);go('hasil')",
];
foreach ($ganti as $pola => $baru) {
    $html = preg_replace($pola, str_replace('$', '\\$', $baru), $html, 1, $n);
    if ($n !== 1) {
        http_response_code(500);
        exit('src/index.html tidak cocok dengan versi PHP ini (pola tidak ditemukan: ' . htmlspecialchars($pola) . ').');
    }
}

$data = json_encode(['accounts' => (object) $akun, 'history' => $riwayat], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
$inject = "<script>window.__DB=$data;\n"
    . "function __save(t){fetch('api/transaksi.php',{method:'POST',headers:{'Content-Type':'application/json'},"
    . "body:JSON.stringify(t)}).catch(()=>{})}</script>\n";
echo str_replace('</head>', $inject . '</head>', $html);
