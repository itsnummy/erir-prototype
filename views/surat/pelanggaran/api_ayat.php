<?php

header('Content-Type: application/json; charset=utf-8');
if (!er()) {
    http_response_code(403);
    echo json_encode(['error' => 'Akses ditolak']);
    return;
}
$tanggal = (string) ($_GET['tanggal'] ?? date('Y-m-d'));
$date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
if (!$date || $date->format('Y-m-d') !== $tanggal) {
    http_response_code(400);
    echo json_encode(['error' => 'Tanggal tidak valid']);
    return;
}
try {
    if (($_GET['mode'] ?? '') === 'pasals') {
        $pasals = all(
            ('SELECT p.id_pasal,p.nomor_pasal,p.tentang_pasal FROM pasal_peraturan p JOIN '
                . 'dok_per d ON d.id_peraturan=p.id_peraturan WHERE d.berlaku_mulai<=? AND '
                . 'd.berlaku_selesai>=? ORDER BY p.nomor_pasal'),
            [$tanggal, $tanggal],
        );
        $valid = all(
            ('SELECT a.id_ayat FROM ayat_pasal a JOIN pasal_peraturan p ON '
                . 'p.id_pasal=a.id_pasal JOIN dok_per d ON d.id_peraturan=p.id_peraturan WHERE '
                . 'd.berlaku_mulai<=? AND d.berlaku_selesai>=?'),
            [$tanggal, $tanggal],
        );
        echo json_encode(
            ['pasals' => $pasals, 'valid_ayat' => array_column($valid, 'id_ayat')],
            JSON_UNESCAPED_UNICODE,
        );
    } else {
        $id = (int) ($_GET['id_pasal'] ?? 0);
        echo json_encode(
            all(
                ('SELECT a.id_ayat,a.poin_ayat,a.isi_ayat FROM ayat_pasal a JOIN '
                    . 'pasal_peraturan p ON p.id_pasal=a.id_pasal JOIN dok_per d ON '
                    . 'd.id_peraturan=p.id_peraturan WHERE a.id_pasal=? AND d.berlaku_mulai<=? AND '
                    . 'd.berlaku_selesai>=? ORDER BY a.poin_ayat'),
                [$id, $tanggal, $tanggal],
            ),
            JSON_UNESCAPED_UNICODE,
        );
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Data pasal belum dapat dimuat.']);
}
