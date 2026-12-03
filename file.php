<?php

session_start();
require __DIR__ . '/config.php';
if (!me()) {
    http_response_code(403);
    exit('Login diperlukan.');
}
$id = (int) ($_GET['id'] ?? 0);
$r = one(
    ('SELECT t.bukti_pendukung,k.kode_cabang FROM transaksi_permohonan t JOIN '
        . 'karyawan k ON k.nik_ktp=t.nik_terlapor WHERE t.id_tiket=?'),
    [$id],
);
if (!$r || !canSee($r) || !$r['bukti_pendukung']) {
    http_response_code(404);
    exit('Lampiran tidak tersedia.');
}
$path = __DIR__ . '/uploads/' . basename($r['bukti_pendukung']);
if (!is_file($path)) {
    http_response_code(404);
    exit('Berkas tidak ditemukan.');
}
$type = mime_content_type($path);
if (!in_array($type, ['application/pdf', 'image/png', 'image/jpeg'], true)) {
    http_response_code(403);
    exit('Jenis berkas tidak diizinkan.');
}
header('Content-Type: ' . $type);
header(
    'Content-Disposition: inline; filename="bukti-pendukung.' .
        pathinfo($path, PATHINFO_EXTENSION) .
        '"',
);
header('X-Content-Type-Options: nosniff');
readfile($path);
