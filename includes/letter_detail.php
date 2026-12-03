<?php

$storedInput = $_SESSION['letter_input'] ?? null;
$letterError = null;
$letterErrorField = null;
$input = [];
$storedReadOnly = letterExpired($record) || $record['status_surat'] === 'Dibatalkan';
if ($storedInput && (int) $storedInput['ticket'] === (int) $record['id_tiket']) {
    $letterError = $storedInput['error'];
    $letterErrorField = $storedInput['field'];
    $input = $storedInput['values'];
    foreach (
        [
            'id_jenis_surat',
            'tgl_terbit',
            'bulan_surat',
            'tgl_mulai',
            'tgl_selesai',
            'cc_kepada',
            'alasan_revisi',
        ] as $key
    ) {
        if (
            !empty($record['tgl_simpan_kirim']) &&
            in_array($key, ['id_jenis_surat', 'bulan_surat'], true)
        ) {
            continue;
        }
        if (isset($input[$key]) && is_scalar($input[$key]) && !$storedReadOnly) {
            $record[$key] = (string) $input[$key];
        }
    }
}
$numberLocked = !empty($record['tgl_simpan_kirim']);
function letterFieldError(string $field): string
{
    global $letterError, $letterErrorField;
    return $letterErrorField === $field
        ? '<small class="field-error" role="alert">' . h($letterError) . '</small>'
        : '';
}
$pts = $record['id_surat']
    ? all('SELECT * FROM detail_pelanggaran WHERE id_surat=? ORDER BY urutan_poin', [
        $record['id_surat'],
    ])
    : [];
if (array_key_exists('poin', $input)) {
    $pts = array_map(fn ($p) => ['isi_pelanggaran' => (string) $p], (array) $input['poin']);
}
$historyDate = $record['tgl_terbit'] ?: date('Y-m-d');
$prev = activeEmployeeLetters($record['nik_ktp'], (int) $record['id_tiket'], $historyDate);
$pTypes = array_map('intval', array_column($prev, 'id_jenis_surat'));
$hasPreviousST = hasPreviousSTRequest($record['nik_ktp'], (int) $record['id_tiket']);
$allowed = allowedLetterTypes($pTypes, $hasPreviousST);
$defaultType =
    $record['id_jenis_surat'] ?:
    (in_array(3, $pTypes, true)
        ? 4
        : (in_array(2, $pTypes, true)
            ? 3
            : ($hasPreviousST
                ? 2
                : 1)));
$previousDetails = [];
$inherited = [];
foreach ($prev as $previous) {
    $sid = (int) $previous['id_surat'];
    $previous['points'] = all(
        ('SELECT isi_pelanggaran FROM detail_pelanggaran WHERE id_surat=? '
            . 'ORDER BY urutan_poin'),
        [$sid],
    );
    $previous['articles'] = all(
        ('SELECT a.id_ayat,a.id_pasal,p.nomor_pasal,a.poin_ayat,a.isi_ayat,'
            . 'd.berlaku_mulai,d.berlaku_selesai FROM surat_dasar_pasal x JOIN ayat_pasal '
            . 'a ON a.id_ayat=x.id_ayat JOIN pasal_peraturan p ON p.id_pasal=a.id_pasal '
            . 'JOIN dok_per d ON d.id_peraturan=p.id_peraturan WHERE x.id_surat=? ORDER BY '
            . 'x.no_urut'),
        [$sid],
    );
    foreach ($previous['articles'] as $article) {
        if (
            $article['berlaku_mulai'] <= $historyDate &&
            $article['berlaku_selesai'] >= $historyDate
        ) {
            $inherited[(int) $article['id_ayat']] = $article;
        }
    }
    $previousDetails[] = $previous;
}
$sel = $record['id_surat']
    ? array_map(
        'intval',
        array_column(
            all('SELECT id_ayat FROM surat_dasar_pasal WHERE id_surat=? ORDER BY no_urut', [
                $record['id_surat'],
            ]),
            'id_ayat',
        ),
    )
    : array_keys($inherited);
if (array_key_exists('ayat', $input)) {
    $sel = array_values(array_unique(array_map('intval', (array) $input['ayat'])));
}
$selectedDetails = $sel
    ? all(
        ('SELECT a.id_ayat,a.id_pasal,p.nomor_pasal,a.poin_ayat,a.isi_ayat,'
            . 'd.berlaku_mulai,d.berlaku_selesai FROM ayat_pasal a JOIN pasal_peraturan p '
            . 'ON p.id_pasal=a.id_pasal JOIN dok_per d ON d.id_peraturan=p.id_peraturan '
            . 'WHERE a.id_ayat IN (') .
            implode(',', array_fill(0, count($sel), '?')) .
            ')',
        $sel,
    )
    : [];
$docdate = $record['tgl_terbit'] ?: date('Y-m-d');
$pasals = all(
    ('SELECT p.id_pasal,p.nomor_pasal,p.tentang_pasal,d.nama_peraturan FROM '
        . 'pasal_peraturan p JOIN dok_per d ON d.id_peraturan=p.id_peraturan WHERE '
        . 'd.berlaku_mulai<=? AND d.berlaku_selesai>=? ORDER BY p.nomor_pasal'),
    [$docdate, $docdate],
);

$selectedEntries = array_map(
    fn ($a) => [
        (int) $a['id_ayat'],
        [
            'text' =>
                'Pasal ' .
                preg_replace('/^pasal\s+/i', '', trim($a['nomor_pasal'])) .
                ' ayat ' .
                $a['poin_ayat'] .
                ': ' .
                $a['isi_ayat'],
            'valid' => $a['berlaku_mulai'] <= $docdate && $a['berlaku_selesai'] >= $docdate,
        ],
    ],
    $selectedDetails,
);
