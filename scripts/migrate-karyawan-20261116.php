<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}
require_once __DIR__ . '/../config.php';
function employeeColumnExists(string $table, string $column): bool
{
    return one(
        ('SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE '
            . 'TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?'),
        [$table, $column],
    ) !== null;
}
function employeeForeignKeys(): array
{
    return all(
        ('SELECT CONSTRAINT_NAME,TABLE_NAME,COLUMN_NAME,REFERENCED_TABLE_NAME,'
            . 'REFERENCED_COLUMN_NAME,ORDINAL_POSITION FROM '
            . 'information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND '
            . 'REFERENCED_TABLE_NAME IS NOT NULL ORDER BY TABLE_NAME,CONSTRAINT_NAME,'
            . 'ORDINAL_POSITION'),
    );
}
function employeeAddForeign(string $table, string $name): void
{
    if (
        !one(
            ("SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE "
                . "TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME='atasan' AND "
                . "SEQ_IN_INDEX=1"),
            [$table],
        )
    ) {
        db()->exec("ALTER TABLE `$table` ADD INDEX `idx_atasan` (`atasan`)");
    }
    if (
        !one(
            ('SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE '
                . 'CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME=? AND CONSTRAINT_NAME=?'),
            [$table, $name],
        )
    ) {
        db()->exec(
            "ALTER TABLE `$table` ADD CONSTRAINT `$name` FOREIGN KEY (`atasan`) REFERENCES karyawan(nik_ktp)",
        );
    }
}
try {
    $dir = __DIR__ . '/../storage/backups';
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
        throw new RuntimeException('Direktori cadangan tidak tersedia.');
    }
    if (file_put_contents($dir . '/.htaccess', "Require all denied\n") === false) {
        throw new RuntimeException('Perlindungan cadangan gagal.');
    }
    $snapshot = [];
    foreach (
        [
            'karyawan',
            'cabang',
            'departemen',
            'riwayat_nik_karyawan',
            'transaksi_permohonan',
            'permohonan_pemanggilan',
        ] as $table
    ) {
        $snapshot[$table] = all("SELECT * FROM `$table`");
        $snapshot['_schema'][$table] = array_values(one("SHOW CREATE TABLE `$table`"))[1];
    }
    $backup =
        $dir .
        '/karyawan-before-normalize-' .
        date('Ymd-His') .
        '-' .
        bin2hex(random_bytes(3)) .
        '.json';
    $snapshot['_user_reference'] = all('SELECT id_user,nik_pemohon FROM users');
    if (
        file_put_contents(
            $backup,
            json_encode(
                $snapshot,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
            ),
            LOCK_EX,
        ) === false
    ) {
        throw new RuntimeException('Cadangan gagal; perubahan dibatalkan.');
    }
    foreach (['karyawan', 'riwayat_nik_karyawan'] as $table) {
        if (!employeeColumnExists($table, 'atasan')) {
            db()->exec("ALTER TABLE `$table` ADD COLUMN atasan varchar(20) DEFAULT NULL");
        }
    }
    if (employeeColumnExists('karyawan', 'kode_atasan')) {
        q('UPDATE karyawan SET atasan=COALESCE(atasan,kode_atasan)');
    }
    q(
        ('UPDATE riwayat_nik_karyawan r JOIN karyawan k ON k.nik_ktp=r.nik_ktp SET '
            . 'r.atasan=COALESCE(r.atasan,k.atasan)'),
    );
    foreach (employeeForeignKeys() as $fk) {
        if ($fk['TABLE_NAME'] === 'karyawan' && $fk['COLUMN_NAME'] === 'kode_atasan') {
            db()->exec('ALTER TABLE karyawan DROP FOREIGN KEY `' . $fk['CONSTRAINT_NAME'] . '`');
        }
    }
    employeeAddForeign('karyawan', 'fk_karyawan_atasan');
    employeeAddForeign('riwayat_nik_karyawan', 'fk_riwayat_nik_atasan');
    $employees = all(
        ("SELECT nik_ktp,nik,nama FROM karyawan ORDER BY CASE WHEN nik REGEXP "
            . "'^K[0-9]+$' THEN 0 ELSE 1 END,CAST(SUBSTRING(nik,2) AS UNSIGNED),nik_ktp"),
    );
    $next = 1;
    foreach ($employees as $employee) {
        if (preg_match('/^K([0-9]+)$/', $employee['nik'], $match)) {
            $next = max($next, (int) $match[1] + 1);
        }
    }
    $mapping = [];
    foreach ($employees as $employee) {
        $nik = preg_match('/^K[0-9]{4,}$/', $employee['nik'])
            ? $employee['nik']
            : 'K' . str_pad((string) $next++, 4, '0', STR_PAD_LEFT);
        $mapping[] = [
            'old_ktp' => $employee['nik_ktp'],
            'old_nik' => $employee['nik'],
            'new_nik' => $nik,
        ];
    }
    usort(
        $mapping,
        fn ($a, $b) => (int) substr($a['new_nik'], 1) <=> (int) substr($b['new_nik'], 1),
    );
    $changes = 0;
    foreach ($mapping as $i => &$map) {
        $map['new_ktp'] = (string) (3000000 + $i);
        $map['temp_ktp'] = '__EK' . str_pad((string) $i, 8, '0', STR_PAD_LEFT);
        $map['temp_nik'] = '__EN' . str_pad((string) $i, 8, '0', STR_PAD_LEFT);
        if ($map['old_ktp'] !== $map['new_ktp'] || $map['old_nik'] !== $map['new_nik']) {
            $changes++;
        }
    }
    unset($map);
    foreach ($mapping as $map) {
        if (
            one('SELECT nik_ktp FROM karyawan WHERE nik_ktp=? OR nik=?', [
                $map['temp_ktp'],
                $map['temp_nik'],
            ])
        ) {
            throw new RuntimeException('Identitas sementara berbenturan; migrasi dibatalkan.');
        }
    }
    $foreignKeys = employeeForeignKeys();
    $references = [];
    foreach ($foreignKeys as $fk) {
        if (
            $fk['REFERENCED_TABLE_NAME'] === 'karyawan' &&
            $fk['REFERENCED_COLUMN_NAME'] === 'nik_ktp'
        ) {
            $references[$fk['TABLE_NAME'] . '.' . $fk['COLUMN_NAME']] = [
                $fk['TABLE_NAME'],
                $fk['COLUMN_NAME'],
            ];
        }
    }
    if ($changes) {
        db()->exec(
            ('CREATE TEMPORARY TABLE employee_id_map(old_ktp varchar(20) PRIMARY '
                . 'KEY,old_nik varchar(20),temp_ktp varchar(20),temp_nik varchar(20),new_ktp '
                . 'varchar(20),new_nik varchar(20)) ENGINE=InnoDB'),
        );
        foreach ($mapping as $map) {
            q('INSERT INTO employee_id_map VALUES(?,?,?,?,?,?)', [
                $map['old_ktp'],
                $map['old_nik'],
                $map['temp_ktp'],
                $map['temp_nik'],
                $map['new_ktp'],
                $map['new_nik'],
            ]);
        }
        $previousChecks = (int) one('SELECT @@FOREIGN_KEY_CHECKS n')['n'];
        db()->exec('SET FOREIGN_KEY_CHECKS=0');
        try {
            db()->beginTransaction();
            foreach (['riwayat_nik_karyawan', 'permohonan_pemanggilan'] as $table) {
                q(
                    "UPDATE `$table` r JOIN employee_id_map m ON r.nik_ktp=m.old_ktp AND r.nik="
                        . "m.old_nik SET r.nik=m.new_nik",
                );
            }
            q(
                ('UPDATE users u JOIN employee_id_map m ON u.nik_pemohon='
                    . 'm.old_nik SET u.nik_pemohon=m.new_nik'),
            );
            foreach (
                [
                    ['old_ktp', 'temp_ktp', 'old_nik', 'temp_nik'],
                    ['temp_ktp', 'new_ktp', 'temp_nik', 'new_nik'],
                ] as [$from, $to, $fromNik, $toNik]
            ) {
                foreach ($references as [$table, $column]) {
                    q(
                        "UPDATE `$table` r JOIN employee_id_map m ON r.`$column`=m.`$from` SET r.`$column`=m.`$to`",
                    );
                }
                q(
                    "UPDATE karyawan k JOIN employee_id_map m ON k.nik_ktp=m.`$from` "
                        . "SET k.nik_ktp=m.`$to`,k.nik=m.`$toNik`",
                );
            }
            $groups = [];
            foreach ($foreignKeys as $fk) {
                $groups[$fk['TABLE_NAME'] . '.' . $fk['CONSTRAINT_NAME']][] = $fk;
            }
            foreach ($groups as $keys) {
                $local = $keys[0]['TABLE_NAME'];
                $parent = $keys[0]['REFERENCED_TABLE_NAME'];
                $join = [];
                $nonnull = [];
                foreach ($keys as $key) {
                    $join[] =
                        'c.`' .
                        $key['COLUMN_NAME'] .
                        '`=p.`' .
                        $key['REFERENCED_COLUMN_NAME'] .
                        '`';
                    $nonnull[] = 'c.`' . $key['COLUMN_NAME'] . '` IS NOT NULL';
                }
                $missing = one(
                    'SELECT COUNT(*) n FROM `' .
                        $local .
                        '` c LEFT JOIN `' .
                        $parent .
                        '` p ON ' .
                        implode(' AND ', $join) .
                        ' WHERE ' .
                        implode(' AND ', $nonnull) .
                        ' AND p.`' .
                        $keys[0]['REFERENCED_COLUMN_NAME'] .
                        '` IS NULL',
                )['n'];
                if ($missing) {
                    throw new RuntimeException(
                        'Relasi tidak utuh: ' . $local . '.' . $keys[0]['CONSTRAINT_NAME'],
                    );
                }
            }
            if (one('SELECT COUNT(*) n FROM karyawan WHERE atasan=nik_ktp')['n']) {
                throw new RuntimeException('Karyawan tidak boleh menjadi atasannya sendiri.');
            }
            db()->commit();
        } finally {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            db()->exec('SET FOREIGN_KEY_CHECKS=' . $previousChecks);
        }
    }
    foreach (
        [
            'karyawan' => ['supervisor', 'kepala_cabang', 'kode_atasan'],
            'riwayat_nik_karyawan' => ['supervisor', 'kepala_cabang'],
        ] as $table => $columns
    ) {
        foreach ($columns as $column) {
            if (employeeColumnExists($table, $column)) {
                db()->exec("ALTER TABLE `$table` DROP COLUMN `$column`");
            }
        };
    }
    file_put_contents(
        $backup . '.mapping.json',
        json_encode($mapping, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR),
        LOCK_EX,
    );
    echo 'Normalisasi selesai: ' .
        count($mapping) .
        ' karyawan; ' .
        $changes .
        ' identitas diperbarui. Cadangan: ' .
        basename($backup) .
        "\n";
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
