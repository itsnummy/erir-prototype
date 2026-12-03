<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/employee_identity.php';
function revisionColumn(string $table, string $column, string $type): void
{
    if (
        !one(
            ('SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE '
                . 'TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?'),
            [$table, $column],
        )
    ) {
        db()->exec("ALTER TABLE `$table` ADD COLUMN `$column` $type");
    }
}
function revisionForeign(
    string $table,
    string $name,
    string $column,
    string $parent,
    string $remote,
): void {
    if (
        !one(
            ('SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE '
                . 'TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=? AND '
                . 'SEQ_IN_INDEX=1'),
            [$table, $column],
        )
    ) {
        db()->exec("ALTER TABLE `$table` ADD INDEX `{$name}_index` (`$column`)");
    }
    if (
        !one(
            ('SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE '
                . 'CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME=? AND CONSTRAINT_NAME=?'),
            [$table, $name],
        )
    ) {
        db()->exec(
            "ALTER TABLE `$table` ADD CONSTRAINT `$name` FOREIGN KEY (`$column`) REFERENCES `$parent` (`$remote`)",
        );
    }
}
function organizationEmployee(
    string $name,
    string $position,
    string $branch,
    string $department,
    ?string $manager = null,
): string {
    $row = one(
        ('SELECT nik_ktp FROM karyawan WHERE nama=? AND kode_cabang=? AND '
            . 'jabatan=? LIMIT 1'),
        [$name, $branch, $position],
    );
    if ($row) {
        return $row['nik_ktp'];
    }
    $identity = nextEmployeeIdentity();
    q(
        ('INSERT INTO karyawan(nik_ktp,nik,nama,kode_cabang,kode_dept,jabatan,alamat,'
            . 'no_hp,atasan,jenis_unit) VALUES(?,?,?,?,?,?,?,?,?,?)'),
        [
            $identity['nik_ktp'],
            $identity['nik'],
            $name,
            $branch,
            $department,
            $position,
            'Alamat kantor ' . $branch,
            '',
            $manager,
            $branch === 'HO' ? 'HO' : 'Cabang',
        ],
    );
    return $identity['nik_ktp'];
}
try {
    $dir = __DIR__ . '/../storage/backups';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    if (file_put_contents($dir . '/.htaccess', "Require all denied\n") === false) {
        throw new RuntimeException('Perlindungan direktori cadangan gagal.');
    }
    $snapshot = [];
    foreach (
        [
            'karyawan',
            'cabang',
            'departemen',
            'permohonan_pemanggilan',
            'surat_pemanggilan',
            'lampiran_pemanggilan',
            'riwayat_nik_karyawan',
        ] as $table
    ) {
        $snapshot[$table] = all("SELECT * FROM `$table`");
    }
    $backup =
        $dir . '/revisi-pemanggilan-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.json';
    if (
        file_put_contents(
            $backup,
            json_encode(
                $snapshot,
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR,
            ),
            LOCK_EX,
        ) === false
    ) {
        throw new RuntimeException('Cadangan gagal; migrasi dibatalkan.');
    }
    revisionColumn('karyawan', 'atasan', 'varchar(20) DEFAULT NULL');
    if (
        one(
            ("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE "
                . "TABLE_SCHEMA=DATABASE() AND TABLE_NAME='karyawan' AND "
                . "COLUMN_NAME='kode_atasan'"),
        )
    ) {
        q('UPDATE karyawan SET atasan=COALESCE(atasan,kode_atasan)');
    }
    revisionColumn('karyawan', 'jenis_unit', "enum('Cabang','HO') NOT NULL DEFAULT 'Cabang'");
    revisionColumn('cabang', 'nik_kepala_cabang', 'varchar(20) DEFAULT NULL');
    revisionColumn('cabang', 'kota', 'varchar(100) DEFAULT NULL');
    revisionColumn('departemen', 'nik_kepala_departemen', 'varchar(20) DEFAULT NULL');
    foreach (
        [
            'cetak_dikonfirmasi_at' => 'datetime DEFAULT NULL',
            'pengiriman_dikonfirmasi_at' => 'datetime DEFAULT NULL',
            'kota_surat' => 'varchar(100) DEFAULT NULL',
            'alamat_surat' => 'text DEFAULT NULL',
            'hari_kerja' => 'tinyint NOT NULL DEFAULT 6',
            'versi_alur' => 'tinyint NOT NULL DEFAULT 1',
        ] as $column => $type
    ) {
        revisionColumn('permohonan_pemanggilan', $column, $type);
    }
    db()->beginTransaction();
    q(
        ("INSERT IGNORE INTO cabang(kode_cabang,nama_cabang,sbu,kota) "
            . "VALUES('HO','Head Office','HO','Jakarta')"),
    );
    q(
        ("INSERT IGNORE INTO departemen(kode_dept,nama_dept) VALUES('ACC',"
            . "'Accounting'),('MGT','Manajemen')"),
    );
    q("UPDATE cabang SET kota=nama_cabang WHERE kota IS NULL OR kota=''");
    $gm = organizationEmployee('General Manajer', 'General Manajer', 'HO', 'MGT');
    foreach (all('SELECT * FROM departemen') as $department) {
        if ($department['kode_dept'] === 'MGT') {
            continue;
        }
        $head = organizationEmployee(
            'Head ' . $department['nama_dept'],
            'Department Head ' . $department['nama_dept'],
            'HO',
            $department['kode_dept'],
            $gm,
        );
        q(
            ('UPDATE departemen SET nik_kepala_departemen='
                . 'COALESCE(nik_kepala_departemen,?) WHERE kode_dept=?'),
            [$head, $department['kode_dept']],
        );
    }
    q(
        ("UPDATE departemen SET "
            . "nik_kepala_departemen=COALESCE(nik_kepala_departemen,?) WHERE "
            . "kode_dept='MGT'"),
        [$gm],
    );
    foreach (all("SELECT * FROM cabang WHERE kode_cabang<>'HO'") as $branch) {
        $example = one(
            ('SELECT h.nama head_name FROM cabang c JOIN karyawan h ON '
                . 'h.nik_ktp=c.nik_kepala_cabang WHERE c.kode_cabang=?'),
            [$branch['kode_cabang']],
        );
        $supervisorRow = one(
            ("SELECT nama FROM karyawan WHERE kode_cabang=? AND jabatan="
                . "'Sales Supervisor' LIMIT 1"),
            [$branch['kode_cabang']],
        );
        if (
            !$example &&
            one(
                ("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE "
                    . "TABLE_SCHEMA=DATABASE() AND TABLE_NAME='karyawan' AND "
                    . "COLUMN_NAME='kepala_cabang'"),
            )
        ) {
            $example = one(
                ("SELECT kepala_cabang head_name,supervisor manager_name FROM karyawan WHERE "
                    . "kode_cabang=? AND kepala_cabang IS NOT NULL AND kepala_cabang<>'' LIMIT 1"),
                [$branch['kode_cabang']],
            );
        }
        $head = organizationEmployee(
            $example['head_name'] ??
                ($branch['kode_cabang'] === 'JKT'
                    ? 'Rina'
                    : 'Kepala Cabang ' . $branch['nama_cabang']),
            'Kepala Cabang',
            $branch['kode_cabang'],
            'MGT',
            $gm,
        );
        q(('UPDATE cabang SET nik_kepala_cabang=COALESCE(nik_kepala_cabang,'
            . '?) WHERE kode_cabang=?'), [
            $head,
            $branch['kode_cabang'],
        ]);
        $supervisor = organizationEmployee(
            $supervisorRow['nama'] ??
                ($example['manager_name'] ?? 'Sales Supervisor ' . $branch['nama_cabang']),
            'Sales Supervisor',
            $branch['kode_cabang'],
            'SLS',
            $head,
        );
        q(
            ("UPDATE karyawan SET atasan=COALESCE(atasan,CASE WHEN kode_dept='SLS' THEN ? "
                . "ELSE ? END) WHERE kode_cabang=? AND nik_ktp NOT IN (?,?)"),
            [$supervisor, $head, $branch['kode_cabang'], $head, $supervisor],
        );
    }
    foreach (
        all(
            ("SELECT k.nik_ktp,d.nik_kepala_departemen FROM karyawan k JOIN departemen d "
                . "USING(kode_dept) WHERE k.kode_cabang='HO'"),
        ) as $employee
    ) {
        if ($employee['nik_kepala_departemen'] !== $employee['nik_ktp']) {
            q('UPDATE karyawan SET atasan=COALESCE(atasan,?) WHERE nik_ktp=?', [
                $employee['nik_kepala_departemen'],
                $employee['nik_ktp'],
            ]);
        }
    }
    organizationEmployee(
        'Staff Accounting',
        'Staff Accounting',
        'HO',
        'ACC',
        one("SELECT nik_kepala_departemen FROM departemen WHERE kode_dept='ACC'")[
            'nik_kepala_departemen'
        ],
    );
    q(("UPDATE karyawan SET jenis_unit=CASE WHEN kode_cabang='HO' THEN "
        . "'HO' ELSE 'Cabang' END"));
    q(
        ('UPDATE permohonan_pemanggilan SET '
            . ('cetak_dikonfirmasi_at=COALESCE(cetak_dikonfirmasi_at,tanggal_kirim),'
                . 'pengiriman_dikonfirmasi_at=COALESCE(pengiriman_dikonfirmasi_at,'
                . 'tanggal_kirim) WHERE versi_alur=1 AND tanggal_kirim IS NOT NULL')),
    );
    q(
        ("UPDATE permohonan_pemanggilan SET hari_kerja=CASE WHEN kode_cabang='HO' "
            . "THEN 5 ELSE 6 END WHERE versi_alur=1"),
    );
    db()->commit();
    revisionForeign('karyawan', 'fk_karyawan_atasan', 'atasan', 'karyawan', 'nik_ktp');
    revisionForeign('cabang', 'fk_cabang_kepala', 'nik_kepala_cabang', 'karyawan', 'nik_ktp');
    revisionForeign(
        'departemen',
        'fk_departemen_kepala',
        'nik_kepala_departemen',
        'karyawan',
        'nik_ktp',
    );
    $panggilanBackupName = basename($backup);
    require __DIR__ . '/migrate-karyawan-20261116.php';
    echo 'Migrasi pemanggilan selesai; cadangan: ' . $panggilanBackupName . "\n";
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
