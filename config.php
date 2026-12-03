<?php

declare(strict_types=1);
date_default_timezone_set('Asia/Jakarta');
// Aktifkan kembali saat pengembangan Dashboard dilanjutkan.
const DASHBOARD_ENABLED = false;
define('DB_HOST', getenv('ERIR_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('ERIR_DB_NAME') ?: 'erir_prototype');
const DB_USER = 'root';
const DB_PASS = '';
function db(): PDO
{
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ],
        );
    }
    return $pdo;
}
function q(string $sql, array $a = []): PDOStatement
{
    $s = db()->prepare($sql);
    $s->execute($a);
    return $s;
}
function one(string $sql, array $a = []): ?array
{
    return q($sql, $a)->fetch() ?: null;
}
function all(string $sql, array $a = []): array
{
    return q($sql, $a)->fetchAll();
}
function h($s): string
{
    return htmlspecialchars((string) ($s ?? ''), ENT_QUOTES, 'UTF-8');
}
function me(): ?array
{
    return $_SESSION['user'] ?? null;
}
function er(): bool
{
    return (me()['role'] ?? '') === 'ERIR';
}
function canAccessEmployeeBranches(): bool
{
    return er() || (me()['role'] ?? '') === 'PIMPINAN';
}
function canSee(array $r): bool
{
    return canAccessEmployeeBranches() ||
        ((me()['role'] ?? '') === 'CABANG' &&
            !empty(me()['kode_cabang']) &&
            ($r['kode_cabang'] ?? null) === me()['kode_cabang']);
}
function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function flash(string $s): void
{
    $_SESSION['flash'] = $s;
}
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit();
}
function audit(string $a, string $entity, int $id = 0, string $detail = ''): void
{
    q(('INSERT INTO audit_log(id_user,aksi,entitas,id_entitas,detail) '
        . 'VALUES(?,?,?,?,?)'), [
        me()['id_user'] ?? null,
        $a,
        $entity,
        $id,
        $detail,
    ]);
}
function mailSim(?int $id, string $to, string $subject, string $body): void
{
    q('INSERT INTO notifikasi_email(id_tiket,tujuan,subjek,pesan) VALUES(?,?,?,?)', [
        $id,
        $to,
        $subject,
        $body,
    ]);
}
function suratCode(int $no, string $type, string $branch, string $month, int $year): string
{
    return sprintf('%03d', $no) .
        '/' .
        $type .
        '/AT-' .
        $branch .
        '/' .
        str_pad($month, 2, '0', STR_PAD_LEFT) .
        '/' .
        $year;
}
function businessDeadline(string $date, int $n): string
{
    $x = new DateTimeImmutable($date);
    $hol = array_column(all('SELECT tanggal FROM kalender_libur'), 'tanggal');
    $hol = array_flip($hol);
    while ($n > 0) {
        $x = $x->modify('+1 day');
        if ((int) $x->format('N') < 6 && !isset($hol[$x->format('Y-m-d')])) {
            $n--;
        }
    }
    return $x->format('Y-m-d');
}
function navUrl(string $page): string
{
    return 'index.php?page=' . $page;
}

function statusBadge(string $status, ?string $receivedAt = null): string
{
    $class = match ($status) {
        'Belum Diproses', 'Pengajuan TTD' => 'status-red',
        'Diterima' => 'status-green',
        'Diproses' => 'status-amber',
        'Dibatalkan' => 'status-gray',
        default => '',
    };
    $html = '<span class="pill ' . h($class) . '">' . h($status) . '</span>';
    if ($status === 'Diterima' && $receivedAt) {
        $date = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $receivedAt);
        $html .=
            '<small class="received-date">Tanggal terima: ' .
            h($date ? $date->format('d/m/Y H:i') : $receivedAt) .
            '</small>';
    }
    return $html;
}

function allowedLetterTypes(array $previousTypes, bool $hasPreviousST = false): array
{
    $types = array_map('intval', $previousTypes);
    $allowed = [1, 2];
    if (in_array(2, $types, true)) {
        $allowed = [1, 2, 3, 5];
    }
    if (in_array(3, $types, true)) {
        $allowed = [2, 3, 4, 5];
    }
    return $hasPreviousST ? array_values(array_diff($allowed, [1])) : $allowed;
}
function activeEmployeeLetters(string $employee, int $ticket, string $date): array
{
    $letters = all(
        ("SELECT s.* FROM surat_peringatan s JOIN transaksi_permohonan t ON "
            . "t.id_tiket=s.id_tiket WHERE t.nik_terlapor=? AND s.id_tiket<>? AND "
            . "s.status_surat IN ('Terbit','Revisi') AND t.tgl_simpan_kirim IS NOT NULL "
            . "AND s.tgl_mulai<=? AND s.tgl_selesai>=? ORDER BY s.tgl_terbit "
            . "DESC,s.id_surat DESC"),
        [$employee, $ticket, $date, $date],
    );
    return highestActiveLetterLevel($letters);
}

function highestActiveLetterLevel(array $letters): array
{
    if (!$letters) {
        return [];
    }
    // ST < SP1 < SP2 < SP3 < SP Pertama dan Terakhir.
    $levels = [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5];
    $highest = max(
        array_map(fn ($letter) => $levels[(int) $letter['id_jenis_surat']] ?? 0, $letters),
    );
    return array_values(
        array_filter(
            $letters,
            fn ($letter) => ($levels[(int) $letter['id_jenis_surat']] ?? 0) === $highest,
        ),
    );
}

function letterExpired(array $letter, ?string $today = null): bool
{
    return !empty($letter['tgl_selesai']) && $letter['tgl_selesai'] < ($today ?? date('Y-m-d'));
}

function branchActionsLocked(array $ticket): bool
{
    return !er() &&
        (me()['role'] ?? '') !== 'PIMPINAN' &&
        (($ticket['status_tiket'] ?? '') === 'Diterima' || !empty($ticket['cetak_dikonfirmasi']));
}

function letterValidityStatus(array $letter, ?string $today = null): string
{
    if (
        ($letter['status_surat'] ?? '') === 'Dibatalkan' ||
        ($letter['status_tiket'] ?? '') === 'Dibatalkan'
    ) {
        return 'Dibatalkan';
    }
    if (
        empty($letter['id_surat']) ||
        empty($letter['tgl_simpan_kirim']) ||
        !in_array($letter['status_surat'] ?? '', ['Terbit', 'Revisi'], true)
    ) {
        return 'Belum Terbit';
    }
    $today = $today ?? date('Y-m-d');
    if (letterExpired($letter, $today)) {
        return 'Berakhir';
    }
    if (!empty($letter['tgl_mulai']) && $letter['tgl_mulai'] > $today) {
        return 'Belum Berlaku';
    }
    return 'Aktif';
}

function letterValidityBadge(array $letter): string
{
    $status = letterValidityStatus($letter);
    $class = match ($status) {
        'Aktif' => 'status-green',
        'Belum Berlaku' => 'status-amber',
        default => 'status-gray',
    };
    return '<span class="pill ' . h($class) . '">' . h($status) . '</span>';
}

function hasPreviousSTRequest(string $employee, int $currentTicket): bool
{
    return one(
        ('SELECT t.id_tiket FROM transaksi_permohonan t JOIN surat_peringatan s ON '
            . 's.id_tiket=t.id_tiket WHERE t.nik_terlapor=? AND t.id_tiket<>? AND '
            . '(t.id_riwayat_nik IS NULL OR EXISTS (SELECT 1 FROM riwayat_nik_karyawan rn '
            . 'JOIN karyawan current_k ON current_k.nik_ktp=rn.nik_ktp AND '
            . 'current_k.nik=rn.nik WHERE rn.id_riwayat_nik=t.id_riwayat_nik AND '
            . 'rn.status_nik="Aktif")) AND s.id_jenis_surat=1 AND '
            . 't.status_tiket="Diterima" AND t.tgl_simpan_kirim IS NOT NULL AND '
            . 's.status_surat="Terbit" AND s.tgl_mulai IS NOT NULL AND s.tgl_selesai IS '
            . 'NOT NULL LIMIT 1'),
        [$employee, $currentTicket],
    ) !== null;
}

function pendingEmployeeRequest(string $employee): ?array
{
    return one(
        ("SELECT t.id_tiket,t.kode_tiket,t.status_tiket FROM transaksi_permohonan t "
            . "LEFT JOIN surat_peringatan s ON s.id_tiket=t.id_tiket WHERE "
            . "t.nik_terlapor=? AND (t.id_riwayat_nik IS NULL OR EXISTS (SELECT 1 FROM "
            . "riwayat_nik_karyawan rn JOIN karyawan k ON k.nik_ktp=rn.nik_ktp AND "
            . "k.nik=rn.nik WHERE rn.id_riwayat_nik=t.id_riwayat_nik AND "
            . "rn.status_nik='Aktif')) AND t.status_tiket<>'Dibatalkan' AND "
            . "(s.status_surat IS NULL OR s.status_surat<>'Dibatalkan') AND NOT "
            . "(t.status_tiket='Diterima' AND t.tgl_simpan_kirim IS NOT NULL AND "
            . "COALESCE(s.status_surat='Terbit',0) AND s.tgl_mulai IS NOT NULL AND "
            . "s.tgl_selesai IS NOT NULL) ORDER BY t.id_tiket DESC LIMIT 1"),
        [$employee],
    );
}

function pendingRequestMessage(array $ticket): string
{
    return 'Tidak dapat mengajukan kembali. Tiket ' .
        ($ticket['kode_tiket'] ?: '#' . $ticket['id_tiket']) .
        ' masih dalam proses (' .
        $ticket['status_tiket'] .
        ('). Pengajuan baru dapat dibuat setelah surat diterbitkan, memiliki masa '
            . 'berlaku, dan berstatus Diterima.');
}

function currentPrintState(int $ticket): array
{
    $sent = one(
        ("SELECT COALESCE(MAX(a.id),0) id FROM audit_log a JOIN surat_peringatan s ON "
            . "s.id_surat=a.id_entitas WHERE s.id_tiket=? AND a.entitas='surat_peringatan' "
            . "AND a.aksi='send_letter'"),
        [$ticket],
    );
    $since = (int) ($sent['id'] ?? 0);
    $confirmed = one(
        ("SELECT waktu,detail FROM audit_log WHERE entitas='transaksi_permohonan' AND "
            . "id_entitas=? AND aksi='KONFIRMASI_CETAK' AND id>? ORDER BY id LIMIT 1"),
        [$ticket, $since],
    );
    $opened = one(
        ("SELECT id FROM audit_log WHERE entitas='transaksi_permohonan' AND "
            . "id_entitas=? AND aksi='BUKA_CETAK' AND id>? AND id_user=? LIMIT 1"),
        [$ticket, $since, me()['id_user']],
    );
    return [
        'cetak_dikonfirmasi' => $confirmed['waktu'] ?? null,
        'cetak_oleh' => $confirmed['detail'] ?? null,
        'cetak_dibuka' => $opened['id'] ?? null,
    ];
}

function branchPrintAvailable(array $ticket): bool
{
    return !branchActionsLocked($ticket) &&
        !letterExpired($ticket) &&
        !empty($ticket['tgl_simpan_kirim']) &&
        ($ticket['status_surat'] ?? '') === 'Terbit' &&
        ($ticket['status_tiket'] ?? '') === 'Pengajuan TTD';
}
