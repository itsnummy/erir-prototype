<?php

require_once __DIR__ . '/../includes/letter_service.php';
if (!er()) {
    throw new Exception('Akses ER/IR diperlukan.');
}
$id = (int) ($_POST['id_tiket'] ?? 0);
db()->beginTransaction();
$r = one(
    ('SELECT t.*,k.kode_cabang,k.kode_dept FROM transaksi_permohonan t JOIN '
        . 'karyawan k ON k.nik_ktp=t.nik_terlapor WHERE t.id_tiket=? FOR UPDATE'),
    [$id],
);
if (!$r) {
    throw new Exception('Tiket tidak ditemukan.');
}
$existing = one('SELECT * FROM surat_peringatan WHERE id_tiket=? FOR UPDATE', [$id]);
if (
    $r['status_tiket'] === 'Dibatalkan' ||
    ($existing && $existing['status_surat'] === 'Dibatalkan')
) {
    throw new Exception('Surat yang dibatalkan tidak bisa diubah.');
}
if ($existing && letterExpired($existing)) {
    throw new Exception(
        'Masa berlaku surat telah berakhir. Surat hanya dapat dilihat sebagai detail.',
    );
}
$sent = !empty($r['tgl_simpan_kirim']);
$type = (int) ($_POST['id_jenis_surat'] ?? 0);
$jt = one('SELECT * FROM jenis_surat WHERE id_jenis_surat=?', [$type]);
if (!$jt) {
    throw new LetterValidationException('Jenis surat tidak valid.', 'id_jenis_surat');
}
if ($sent && (!$existing || (int) $existing['id_jenis_surat'] !== $type)) {
    throw new LetterValidationException(
        'Jenis surat dikunci sejak Simpan & Kirim pertama.',
        'id_jenis_surat',
    );
}
$terbit = letterDate('tgl_terbit', 'Tanggal terbit');
$mulai = letterDate('tgl_mulai', 'Tanggal mulai');
$selesai = letterDate('tgl_selesai', 'Tanggal selesai');
if ($selesai < $mulai) {
    throw new LetterValidationException(
        'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
        'tgl_selesai',
    );
}
$month = (int) ($_POST['bulan_surat'] ?? 0);
if ($month < 1 || $month > 12) {
    throw new LetterValidationException('Bulan surat harus antara 1 dan 12.', 'bulan_surat');
}
if ($sent && $month !== (int) $existing['bulan_surat']) {
    throw new LetterValidationException(
        'Bulan nomor surat dikunci sejak Simpan & Kirim pertama.',
        'bulan_surat',
    );
}
$previous = activeEmployeeLetters($r['nik_terlapor'], $id, $terbit);
$allowed = allowedLetterTypes(
    array_column($previous, 'id_jenis_surat'),
    hasPreviousSTRequest($r['nik_terlapor'], $id),
);
if (!$sent && !in_array($type, $allowed, true)) {
    throw new LetterValidationException(
        'Jenis surat tidak sesuai histori SP aktif.',
        'id_jenis_surat',
    );
}
$ayats = array_values(
    array_unique(array_filter(array_map('intval', (array) ($_POST['ayat'] ?? [])))),
);
$max = in_array($type, [1, 2], true) ? 1 : 3;
if (count($ayats) > $max) {
    throw new LetterValidationException(
        'Jumlah ayat maksimal ' . $max . ' untuk surat ini.',
        'ayat',
    );
}
if ($ayats) {
    $ph = implode(',', array_fill(0, count($ayats), '?'));
    $valid = one(
        "SELECT COUNT(*) c FROM ayat_pasal a JOIN pasal_peraturan p ON "
            . "p.id_pasal=a.id_pasal JOIN dok_per d ON d.id_peraturan=p.id_peraturan WHERE "
            . "a.id_ayat IN ($ph) AND d.berlaku_mulai<=? AND d.berlaku_selesai>=?",
        [...$ayats, $terbit, $terbit],
    );
    if ((int) $valid['c'] !== count($ayats)) {
        throw new LetterValidationException(
            ('Ada dasar pasal yang tidak berlaku pada tanggal terbit. Periksa '
                . 'pilihan yang ditandai.'),
            'ayat',
        );
    }
}
$points = array_values(
    array_filter(array_map('trim', (array) ($_POST['poin'] ?? [])), fn ($s) => $s !== ''),
);
if (!$points || count($points) > 3) {
    throw new LetterValidationException('Isi satu sampai tiga poin pelanggaran ER/IR.', 'poin');
}
$revision = $sent && in_array($existing['status_surat'], ['Terbit', 'Revisi'], true);
$reason = trim($_POST['alasan_revisi'] ?? '');
if ($revision && $reason === '') {
    throw new LetterValidationException('Alasan revisi wajib diisi.', 'alasan_revisi');
}
$cc = trim($_POST['cc_kepada'] ?? '');
if (mb_strlen($cc) > 200) {
    throw new LetterValidationException('Tembusan maksimal 200 karakter.', 'cc_kepada');
}
$year = (int) substr($terbit, 0, 4);
// Draf lama yang pernah mendapat nomor tidak mengembalikan sequence yang sudah terpakai.
$no = $sent ? (int) $existing['no_urut'] : 0;
$code = $sent ? $existing['no_surat'] : 'DRAF-TKT-' . $id;
if (!$sent && $action === 'send_letter') {
    [$no, $code] = allocateLetterNumber(
        $type,
        $jt['jenis_surat'],
        $existing['kode_cabang'] ?? $r['kode_cabang'],
        $month,
        $year,
    );
}
$status = $action === 'send_letter' ? 'Terbit' : ($revision ? 'Revisi' : 'Draf');
if ($existing) {
    $sid = (int) $existing['id_surat'];
    if ($revision) {
        $v = one(
            ('SELECT COALESCE(MAX(nomor_revisi),0)+1 n FROM '
                . 'riwayat_perubahan_surat WHERE id_surat=?'),
            [$sid],
        );
        q(
            ('INSERT INTO riwayat_perubahan_surat(id_surat,nomor_revisi,'
                . 'alasan_revisi,id_user) VALUES(?,?,?,?)'),
            [$sid, $v['n'], $reason, me()['id_user']],
        );
    }
    q(
        ('UPDATE surat_peringatan SET '
            . ('id_jenis_surat=?,no_urut=?,bulan_surat=?,tahun_surat=?,no_surat=?,'
                . 'tgl_terbit=?,tgl_mulai=?,tgl_selesai=?,cc_kepada=?,status_surat=? WHERE '
                . 'id_surat=?')),
        [
            $type,
            $no,
            $month,
            $sent ? $existing['tahun_surat'] : $year,
            $code,
            $terbit,
            $mulai,
            $selesai,
            $cc,
            $status,
            $sid,
        ],
    );
} else {
    q(
        ('INSERT INTO surat_peringatan(id_tiket,id_jenis_surat,no_urut,kode_cabang,'
            . 'kode_dept,bulan_surat,tahun_surat,no_surat,tgl_terbit,tgl_mulai,tgl_selesai,'
            . 'status_surat,cc_kepada) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)'),
        [
            $id,
            $type,
            $no,
            $r['kode_cabang'],
            $r['kode_dept'],
            $month,
            $year,
            $code,
            $terbit,
            $mulai,
            $selesai,
            $status,
            $cc,
        ],
    );
    $sid = (int) db()->lastInsertId();
}
q('DELETE FROM detail_pelanggaran WHERE id_surat=?', [$sid]);
foreach ($points as $i => $point) {
    q(
        ('INSERT INTO detail_pelanggaran(id_surat,id_tiket,urutan_poin,'
            . 'isi_pelanggaran) VALUES(?,?,?,?)'),
        [$sid, $id, $i + 1, $point],
    );
}
q('DELETE FROM surat_dasar_pasal WHERE id_surat=?', [$sid]);
foreach ($ayats as $i => $ayat) {
    q('INSERT INTO surat_dasar_pasal(id_surat,id_ayat,no_urut) VALUES(?,?,?)', [
        $sid,
        $ayat,
        $i + 1,
    ]);
}
q(
    ('UPDATE transaksi_permohonan SET '
        . ('status_tiket=?,tgl_diproses=COALESCE(tgl_diproses,NOW()),id_user_erir=?,'
            . 'tgl_simpan_kirim=IF(?="send_letter",NOW(),tgl_simpan_kirim),tgl_cetak=NULL,'
            . 'tgl_terima=NULL WHERE id_tiket=?')),
    [$action === 'send_letter' ? 'Pengajuan TTD' : 'Diproses', me()['id_user'], $action, $id],
);
audit($action, 'surat_peringatan', $sid);
if ($action === 'send_letter') {
    $to = one('SELECT email FROM users WHERE id_user=?', [$r['id_user_pemohon']]);
    $deadline = businessDeadline(
        date('Y-m-d'),
        (int) (one('SELECT nilai FROM konfigurasi_sistem WHERE kunci="deadline_hari_kerja"')[
            'nilai'
        ] ?? 6),
    );
    mailSim(
        $id,
        $to['email'] ?? 'cabang@example.local',
        'Surat siap dicetak: ' . $r['kode_tiket'],
        ('Surat dapat dicetak di menu Cetak dan Riwayat Pembinaan. Kirim hardcopy '
            . 'bertanda tangan ke HO paling lambat ') .
            $deadline .
            '. Email/PDF asli belum dikirim karena mode simulasi.',
    );
}
db()->commit();
unset($_SESSION['letter_input']);
flash(
    $action === 'send_letter'
        ? 'Surat difinalkan. Nomor resmi dikunci dan notifikasi email SIMULASI tercatat.'
        : ($revision
            ? 'Revisi surat tersimpan.'
            : 'Draf tersimpan. Nomor resmi dibuat saat Simpan & Kirim.'),
);
redirect('index.php?page=surat&id=' . $id);
