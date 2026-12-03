<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}
require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/pemanggilan_workflow.php';
$apply = in_array('--apply', $argv, true);
try {
    if ($apply) {
        db()->beginTransaction();
    }
    $sequences = all(
        'SELECT * FROM sequence_nomor_pemanggilan ORDER BY tahun,tingkat' .
            ($apply ? ' FOR UPDATE' : ''),
    );
    $letters = all(
        ('SELECT s.*,p.tingkat FROM surat_pemanggilan s '
            . 'JOIN permohonan_pemanggilan p USING(id_permohonan) '
            . 'ORDER BY s.tahun_surat,s.tgl_terbit,COALESCE(p.tgl_validasi,s.tgl_terbit),s.id_surat') .
            ($apply ? ' FOR UPDATE' : ''),
    );
    $lastNumbers = [];
    $changes = [];
    $numberByRequest = [];
    foreach ($letters as $letter) {
        $year = (int) $letter['tahun_surat'];
        $n = ($lastNumbers[$year] ?? 0) + 1;
        $lastNumbers[$year] = $n;
        $number = panggilanLetterNumber($n, (int) $letter['tingkat'], $year);
        $numberByRequest[(int) $letter['id_permohonan']] = $number;
        if ($letter['no_surat'] !== $number || (int) $letter['no_urut'] !== $n) {
            $changes[] = [
                'id_surat' => (int) $letter['id_surat'],
                'id_permohonan' => (int) $letter['id_permohonan'],
                'nomor_lama' => $letter['no_surat'],
                'nomor_baru' => $number,
                'no_urut' => $n,
            ];
        }
    }
    $expectedSequences = [];
    foreach ($lastNumbers as $year => $n) {
        $expectedSequences[] = ['tingkat' => 0, 'tahun' => $year, 'nomor_terakhir' => $n];
    }
    $sequenceChanged = $sequences != $expectedSequences;
    $activityLogs = all(
        "SELECT * FROM aktivitas_pemanggilan WHERE jenis IN ('PENERBITAN','PENOMORAN_ULANG') " .
            'ORDER BY id' . ($apply ? ' FOR UPDATE' : ''),
    );
    $auditLogs = all(
        "SELECT * FROM audit_log WHERE (aksi='PENERBITAN' AND entitas='permohonan_pemanggilan') " .
            "OR aksi='PENOMORAN_ULANG' ORDER BY id" . ($apply ? ' FOR UPDATE' : ''),
    );
    $activityLogChanges = [];
    foreach ($activityLogs as $log) {
        $requestId = (int) $log['id_permohonan'];
        if ($log['jenis'] === 'PENERBITAN' && isset($numberByRequest[$requestId])) {
            $detail = 'Nomor surat ' . $numberByRequest[$requestId] . ' diterbitkan.';
            if ($log['detail'] !== $detail) {
                $activityLogChanges[] = ['id' => (int) $log['id'], 'detail' => $detail];
            }
        }
    }
    $auditLogChanges = [];
    foreach ($auditLogs as $log) {
        $requestId = (int) ($log['id_entitas'] ?? 0);
        if ($log['aksi'] === 'PENERBITAN' && isset($numberByRequest[$requestId])) {
            $detail = 'Nomor surat ' . $numberByRequest[$requestId] . ' diterbitkan.';
            if ($log['detail'] !== $detail) {
                $auditLogChanges[] = ['id' => (int) $log['id'], 'detail' => $detail];
            }
        }
    }
    $renumberActivityIds = array_column(
        array_filter($activityLogs, static fn(array $log): bool => $log['jenis'] === 'PENOMORAN_ULANG'),
        'id',
    );
    $renumberAuditIds = array_column(
        array_filter($auditLogs, static fn(array $log): bool => $log['aksi'] === 'PENOMORAN_ULANG'),
        'id',
    );
    $backup = null;
    if ($apply && ($changes || $sequenceChanged || $activityLogChanges || $auditLogChanges ||
        $renumberActivityIds || $renumberAuditIds)) {
        $dir = __DIR__ . '/../storage/backups';
        if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
            throw new RuntimeException('Direktori cadangan gagal dibuat.');
        }
        if (file_put_contents($dir . '/.htaccess', "Require all denied\n") === false) {
            throw new RuntimeException('Perlindungan cadangan gagal ditulis.');
        }
        $backup = $dir . '/penomoran-pemanggilan-' . date('Ymd-His') . '-' .
            bin2hex(random_bytes(4)) . '.json';
        $snapshot = json_encode([
            'database' => DB_NAME,
            'created_at' => date(DATE_ATOM),
            'surat_pemanggilan' => $letters,
            'sequence_nomor_pemanggilan' => $sequences,
            'perubahan_nomor' => $changes,
            'aktivitas_penerbitan' => $activityLogs,
            'audit_penerbitan' => $auditLogs,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (file_put_contents($backup, $snapshot, LOCK_EX) !== strlen($snapshot)) {
            throw new RuntimeException('Cadangan gagal ditulis; perubahan dibatalkan.');
        }
        // Nomor sementara menghindari benturan UNIQUE saat nomor saling bertukar.
        $temporaryPrefix = 'RENUMBER-' . bin2hex(random_bytes(8)) . '-';
        foreach ($changes as $change) {
            q('UPDATE surat_pemanggilan SET no_surat=? WHERE id_surat=?', [
                $temporaryPrefix . $change['id_surat'],
                $change['id_surat'],
            ]);
        }
        foreach ($changes as $change) {
            q('UPDATE surat_pemanggilan SET no_surat=?,no_urut=? WHERE id_surat=?', [
                $change['nomor_baru'],
                $change['no_urut'],
                $change['id_surat'],
            ]);
        }
        q('DELETE FROM sequence_nomor_pemanggilan');
        foreach ($lastNumbers as $year => $n) {
            q('INSERT INTO sequence_nomor_pemanggilan(tingkat,tahun,nomor_terakhir) VALUES(0,?,?)', [
                $year,
                $n,
            ]);
        }
        foreach ($activityLogChanges as $change) {
            q('UPDATE aktivitas_pemanggilan SET detail=? WHERE id=?', [$change['detail'], $change['id']]);
        }
        foreach ($auditLogChanges as $change) {
            q('UPDATE audit_log SET detail=? WHERE id=?', [$change['detail'], $change['id']]);
        }
        if ($renumberActivityIds) {
            q("DELETE FROM aktivitas_pemanggilan WHERE jenis='PENOMORAN_ULANG'");
        }
        if ($renumberAuditIds) {
            q("DELETE FROM audit_log WHERE aksi='PENOMORAN_ULANG'");
        }
    }
    if ($apply) {
        db()->commit();
    }
    echo ($apply ? 'Diterapkan' : 'Pratinjau') . ': ' . count($changes) . ' surat.' . PHP_EOL;
    echo 'Log penerbitan diperbarui: ' . (count($activityLogChanges) + count($auditLogChanges)) .
        '; aktivitas penomoran ulang dihapus: ' .
        (count($renumberActivityIds) + count($renumberAuditIds)) . PHP_EOL;
    foreach ($changes as $change) {
        echo '#' . $change['id_surat'] . ': ' . $change['nomor_lama'] . ' -> ' .
            $change['nomor_baru'] . PHP_EOL;
    }
    foreach ($lastNumbers as $year => $n) {
        echo 'Tahun ' . $year . ': nomor berikutnya ' . sprintf('%03d', $n + 1) . PHP_EOL;
    }
    if ($backup !== null) {
        echo 'Cadangan: ' . basename($backup) . PHP_EOL;
    }
    if (!$apply) {
        echo "Gunakan --apply untuk menyimpan perubahan.\n";
    }
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
