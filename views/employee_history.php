<?php

// This endpoint is loaded after authentication by index.php.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (er()) {
    http_response_code(403);
    echo json_encode(['error' => 'Akses ditolak.']);
    return;
}
$employee = one('SELECT nik_ktp,kode_cabang FROM karyawan WHERE nik_ktp=?', [
    (string) ($_GET['employee'] ?? ''),
]);
if ($employee && !canSee($employee)) {
    $employee = null;
}
if (!$employee) {
    http_response_code(404);
    echo json_encode(['error' => 'Karyawan tidak ditemukan atau akses ditolak.']);
    return;
}
$history = all(
    ("SELECT s.id_surat,s.no_surat,s.status_surat,s.tgl_mulai,"
        . "s.tgl_selesai,
 t.status_tiket,t.tgl_simpan_kirim,t.ket_pemohon,"
        . "j.jenis_surat
 FROM transaksi_permohonan t
 JOIN "
        . "surat_peringatan s ON s.id_tiket=t.id_tiket
 JOIN jenis_surat j "
        . "ON j.id_jenis_surat=s.id_jenis_surat
 WHERE t.nik_terlapor=? "
        . "AND t.tgl_simpan_kirim IS NOT NULL
 ORDER BY s.tgl_terbit DESC,"
        . "s.id_surat DESC"),
    [$employee['nik_ktp']],
);
$points = [];
if ($history) {
    $ids = array_column($history, 'id_surat');
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    foreach (
        all(
            "SELECT id_surat,isi_pelanggaran FROM detail_pelanggaran WHERE "
                . "id_surat IN ($placeholders) ORDER BY id_surat,urutan_poin",
            $ids,
        ) as $point
    ) {
        $points[$point['id_surat']][] = $point['isi_pelanggaran'];
    }
}
$result = [];
foreach ($history as $letter) {
    $result[] = [
        'number' => $letter['no_surat'] ?: '-',
        'type' => $letter['jenis_surat'] ?: '-',
        'reasons' => implode("\n", $points[$letter['id_surat']] ?? [$letter['ket_pemohon'] ?: '-']),
        'start' => $letter['tgl_mulai'] ?: '-',
        'end' => $letter['tgl_selesai'] ?: '-',
        'status' => letterValidityStatus($letter),
    ];
}
echo json_encode(['rows' => $result], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
