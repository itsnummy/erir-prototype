<?php

function hitungHariKerja(
    string $tanggal,
    int $n,
    ?array $holidays = null,
    int $workDays = 5,
): string {
    if ($n < 0 || !in_array($workDays, [5, 6], true)) {
        throw new InvalidArgumentException('Perhitungan hari kerja tidak valid.');
    }
    $value = substr($tanggal, 0, 10);
    $day = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$day || $day->format('Y-m-d') !== $value) {
        throw new InvalidArgumentException('Tanggal tidak valid.');
    }
    $closed = array_flip(
        $holidays ?? array_column(all('SELECT tanggal FROM kalender_libur'), 'tanggal'),
    );
    while ($n > 0) {
        $day = $day->modify('+1 day');
        if ((int) $day->format('N') <= $workDays && !isset($closed[$day->format('Y-m-d')])) {
            $n--;
        }
    }
    return $day->format('Y-m-d');
}
function panggilanSchedule(string $sendDate, string $branch, ?array $holidays = null): string
{
    return hitungHariKerja($sendDate, 3, $holidays, $branch === 'HO' ? 5 : 6);
}
function panggilanDates(string $schedule, array $holidays = [], ?string $sendDate = null): array
{
    return [
        'reminder' => substr($schedule, 0, 10),
        'tenggat' => (new DateTimeImmutable($sendDate ?: $schedule))
            ->modify('+3 days')
            ->format('Y-m-d'),
    ];
}
function panggilanDeadlines(array $r): array
{
    return panggilanDates(
        $r['waktu_pemanggilan'],
        [],
        $r['tanggal_kirim'] ?: $r['tanggal_surat'] ?? null,
    );
}
function panggilanDelivered(array $r): bool
{
    return !empty($r['pengiriman_dikonfirmasi_at']);
}
function panggilanDeliveryFiles(array $r, ?array $files = null): array
{
    $files ??= $r['_delivery_files'] ?? all(
        ("SELECT * FROM lampiran_pemanggilan WHERE id_permohonan=? "
            . "AND jenis IN ('Scan surat bertanda tangan','Bukti kirim pos') ORDER BY id_lampiran"),
        [$r['id_permohonan']],
    );
    $available = [];
    foreach ($files as $file) {
        if ((int) $file['id_permohonan'] !== (int) $r['id_permohonan'] ||
            !in_array($file['jenis'], ['Scan surat bertanda tangan', 'Bukti kirim pos'], true)) {
            continue;
        }
        $path = __DIR__ . '/../storage/pemanggilan/' . basename($file['path_file']);
        if (is_file($path) && is_readable($path)) {
            $available[$file['jenis']] = $file;
        }
    }
    return $available;
}
function panggilanAttendanceWindow(array $r): array
{
    $schedule = new DateTimeImmutable($r['waktu_pemanggilan']);
    $noon = $schedule->setTime(12, 0);
    return [
        'opens' => max($schedule, $noon)->format('Y-m-d H:i:s'),
        'closes' => $schedule->modify('+3 days')->setTime(23, 59, 59)->format('Y-m-d H:i:s'),
    ];
}
function panggilanAttendanceOpen(array $r, ?string $now = null): bool
{
    // Tanggal hanya mengatur reminder dan eskalasi, bukan akses konfirmasi.
    return true;
}
function panggilanThirdAvailable(array $r): bool
{
    return (int) $r['tingkat'] === 2 && ($r['hasil_kehadiran'] ?? '') === 'Tidak Hadir';
}
function panggilanSuccessor(array $r, bool $lock = false): ?array
{
    if (!$lock && array_key_exists('id_permohonan_lanjutan', $r)) {
        return $r['id_permohonan_lanjutan']
            ? ['id_permohonan' => (int) $r['id_permohonan_lanjutan']]
            : null;
    }
    return one(
        ('SELECT id_permohonan FROM permohonan_pemanggilan WHERE '
            . 'id_permohonan_sebelumnya=? AND tingkat=? ORDER BY id_permohonan LIMIT 1') .
            ($lock ? ' FOR UPDATE' : ''),
        [$r['id_permohonan'], (int) $r['tingkat'] + 1],
    );
}
function panggilanStatus(array $r): string
{
    return panggilanMainStatus($r);
}
function panggilanTask(array $r): string
{
    if ($r['status_permohonan'] === 'Ditolak') {
        return 'Menunggu perbaikan pemohon';
    }
    if ($r['status_permohonan'] === 'Diajukan') {
        return 'Verifikasi ER/IR';
    }
    if ($r['status_permohonan'] !== 'Disetujui') {
        return 'Arsip';
    }
    if (empty($r['cetak_dikonfirmasi_at'])) {
        return 'Konfirmasi cetak';
    }
    if (!panggilanDelivered($r)) {
        return 'Unggah scan bertanda tangan dan bukti kirim';
    }
    if (empty($r['hasil_kehadiran'])) {
        return 'Konfirmasi kehadiran tersedia; reminder pada hari panggilan pukul 12.00 WIB';
    }
    return empty($r['ho_diterima_at'])
        ? 'Pemanggilan selesai; berkas HO belum diterima'
        : 'Pemanggilan dan administrasi selesai';
}
function panggilanNumber(array $r): string
{
    return !empty($r['no_surat'])
        ? h($r['no_surat'])
        : '<span class="pill status-gray">Belum bernomor</span>';
}
function panggilanEvent(int $id, string $kind, string $detail): void
{
    q(('INSERT INTO aktivitas_pemanggilan(id_permohonan,id_user,jenis,'
        . 'detail) VALUES(?,?,?,?)'), [
        $id,
        me()['id_user'] ?? null,
        $kind,
        $detail,
    ]);
    audit($kind, 'permohonan_pemanggilan', $id, $detail);
}
function panggilanNotify(array $r, string $subject, string $body): void
{
    $recipients = all(
        ("SELECT DISTINCT email FROM users WHERE email IS NOT NULL AND email<>'' AND "
            . "(role='ERIR' OR (role='CABANG' AND kode_cabang=?) OR id_user=?)"),
        [$r['kode_cabang'], $r['id_user_pemohon']],
    );
    if (!$recipients) {
        throw new RuntimeException('Alamat email penerima belum tersedia.');
    }
    foreach ($recipients as $u) {
        q(('INSERT INTO notifikasi_email(id_pemanggilan,tujuan,subjek,'
            . 'pesan) VALUES(?,?,?,?)'), [
            $r['id_permohonan'],
            $u['email'],
            '[PG-' . $r['id_permohonan'] . '] ' . $subject,
            $r['nama'] . ' / NIK ' . $r['nik'] . ' / Panggilan ' . $r['tingkat'] . "\n" . $body,
        ]);
    }
}
function panggilanNotifyRole(array $r, string $role, string $subject, string $body): void
{
    $recipients = all(
        ("SELECT DISTINCT email FROM users WHERE email IS NOT NULL AND "
            . "email<>'' AND role=?") .
            ($role === 'CABANG' ? ' AND kode_cabang=?' : ''),
        $role === 'CABANG' ? [$role, $r['kode_cabang']] : [$role],
    );
    foreach ($recipients as $u) {
        q(('INSERT INTO notifikasi_email(id_pemanggilan,tujuan,subjek,'
            . 'pesan) VALUES(?,?,?,?)'), [
            $r['id_permohonan'],
            $u['email'],
            '[PG-' . $r['id_permohonan'] . '] ' . $subject,
            $body,
        ]);
    }
}
function panggilanContinuationError(array $r, ?string $today = null): ?string
{
    if ($r['status_permohonan'] !== 'Disetujui') {
        return 'Surat sebelumnya belum terbit.';
    }
    if ($r['hasil_kehadiran'] !== 'Tidak Hadir') {
        return 'Surat sebelumnya harus berstatus Tidak Hadir.';
    }
    return panggilanDelivered($r) ? null : 'Bukti pengiriman surat sebelumnya belum lengkap.';
}
function panggilanSpecialError(array $r): ?string
{
    return panggilanThirdAvailable($r)
        ? panggilanContinuationError($r)
        : 'Surat ketiga hanya tersedia dari panggilan kedua Tidak Hadir.';
}
function panggilanDateInput(string $key, bool $optional = false): ?string
{
    $value = trim($_POST[$key] ?? '');
    if ($optional && $value === '') {
        return null;
    }
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$d || $d->format('Y-m-d') !== $value) {
        throw new RuntimeException('Tanggal tidak valid: ' . $key);
    }
    return $value;
}
function panggilanTimeInput(string $key): string
{
    $value = trim($_POST[$key] ?? '');
    $d = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
    if (!$d || $d->format('Y-m-d\TH:i') !== $value) {
        throw new RuntimeException('Waktu tidak valid.');
    }
    return $d->format('Y-m-d H:i:s');
}
function panggilanUpload(
    int $id,
    string $field,
    string $kind,
    array &$uploaded,
    bool $required = true,
): void {
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            throw new RuntimeException('Lampiran wajib: ' . $kind);
        }
        return;
    }
    if (!is_scalar($f['error']) || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Lampiran maksimal 3 MB: ' . $kind);
    }
    $mime = mime_content_type($f['tmp_name']);
    $ext = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;
    if (!$ext) {
        throw new RuntimeException('Lampiran harus PDF/JPG/PNG.');
    }
    $dir = dirname(__DIR__) . '/storage/pemanggilan';
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
        throw new RuntimeException('Penyimpanan tidak tersedia.');
    }
    $name = bin2hex(random_bytes(20)) . '.' . $ext;
    $path = $dir . '/' . $name;
    if (!move_uploaded_file($f['tmp_name'], $path)) {
        throw new RuntimeException('Unggah gagal.');
    }
    $uploaded[] = $path;
    q(
        ('INSERT INTO lampiran_pemanggilan(id_permohonan,nama_file_asli,path_file,'
            . 'mime_type,ukuran_file,jenis) VALUES(?,?,?,?,?,?)'),
        [$id, mb_substr(basename($f['name']), 0, 255), $name, $mime, $f['size'], $kind],
    );
}
function panggilanLetterNumber(int $number, int $level, int $year): string
{
    return sprintf('%03d/HRD/ERIR/Spang%d/%d', $number, $level, $year);
}
function panggilanNextNumber(int $year): int
{
    if (!db()->inTransaction()) {
        throw new LogicException('Penomoran surat harus dilakukan dalam transaksi.');
    }
    // Tingkat 0 menyimpan urutan bersama seluruh jenis dan cabang per tahun.
    q('INSERT IGNORE INTO sequence_nomor_pemanggilan(tingkat,tahun) VALUES(0,?)', [$year]);
    $seq = one(
        ('SELECT nomor_terakhir FROM sequence_nomor_pemanggilan WHERE '
            . 'tingkat=0 AND tahun=? FOR UPDATE'),
        [$year],
    );
    $existing = one(
        ('SELECT GREATEST('
            . '(SELECT COALESCE(MAX(no_urut),0) FROM surat_pemanggilan WHERE tahun_surat=?),'
            . '(SELECT COALESCE(MAX(nomor_terakhir),0) FROM sequence_nomor_pemanggilan '
            . 'WHERE tahun=?)) nomor_terakhir'),
        [$year, $year],
    );
    $n = max((int) $seq['nomor_terakhir'], (int) $existing['nomor_terakhir']) + 1;
    q(
        ('UPDATE sequence_nomor_pemanggilan SET nomor_terakhir=? WHERE '
            . 'tingkat=0 AND tahun=?'),
        [$n, $year],
    );
    return $n;
}
function panggilanIssue(array $r): void
{
    if (
        one('SELECT id_surat FROM surat_pemanggilan WHERE id_permohonan=?', [$r['id_permohonan']])
    ) {
        throw new RuntimeException('Surat sudah diterbitkan.');
    }
    $date = $r['tanggal_kirim'] ?: $r['tanggal_surat'] ?? date('Y-m-d');
    $r['tanggal_kirim'] = $date;
    if ((int) ($r['versi_alur'] ?? 1) === 1) {
        $person = one('SELECT alamat FROM karyawan WHERE nik_ktp=?', [$r['nik_ktp']]);
        $unit = one('SELECT kota FROM cabang WHERE kode_cabang=?', [$r['kode_cabang']]);
        q(
            ('UPDATE permohonan_pemanggilan SET '
                . ('tanggal_kirim=?,versi_alur=2,alamat_surat=COALESCE(alamat_surat,?),'
                    . 'kota_surat=COALESCE(kota_surat,?) WHERE id_permohonan=?')),
            [
                $date,
                $person['alamat'] ?? '',
                $unit['kota'] ?? $r['nama_cabang'],
                $r['id_permohonan'],
            ],
        );
    }
    $year = (int) substr($date, 0, 4);
    $n = panggilanNextNumber($year);
    $number = panggilanLetterNumber($n, (int) $r['tingkat'], $year);
    q(
        ('INSERT INTO surat_pemanggilan(id_permohonan,no_surat,no_urut,tahun_surat,'
            . 'tgl_terbit) VALUES(?,?,?,?,CURDATE())'),
        [$r['id_permohonan'], $number, $n, $year],
    );
    q(
        ("UPDATE permohonan_pemanggilan SET "
            . "status_permohonan='Disetujui',id_user_validator=?,tgl_validasi=NOW() WHERE "
            . "id_permohonan=?"),
        [me()['id_user'], $r['id_permohonan']],
    );
    panggilanEvent(
        (int) $r['id_permohonan'],
        'PENERBITAN',
        'Nomor surat ' . $number . ' diterbitkan.',
    );
    panggilanNotify(
        $r,
        'Surat terbit ' . $number,
        ('Cetak tanpa kop, tandatangani, lalu unggah scan bertanda tangan dan bukti '
            . 'kirim. Fotokopi surat bertanda tangan sebelum dikirim. Kirim salinan dan '
            . 'bukti kirim ke HO paling lambat ') .
            panggilanDeadlines($r)['tenggat'] .
            ' (H+3 hari kalender dari tanggal kirim). Konfirmasi kehadiran tersedia setelah bukti ' .
            'pengiriman lengkap, tanpa batas buka/tutup tanggal. Reminder tetap pada hari panggilan pukul 12.00 WIB.',
    );
}
require_once __DIR__ . '/pemanggilan_reminders.php';
