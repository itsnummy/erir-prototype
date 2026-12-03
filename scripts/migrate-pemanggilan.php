<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}
require __DIR__ . '/../config.php';
try {
    if (
        one(
            ("SELECT COUNT(*) total FROM information_schema.tables WHERE "
                . "table_schema=DATABASE() AND table_name='permohonan_pemanggilan'"),
        )['total']
    ) {
        $backup =
            __DIR__ .
            '/../storage/backups/pemanggilan-before-migration-' .
            date('Ymd-His') .
            '-' .
            bin2hex(random_bytes(3)) .
            '.json';
        $tables = ['permohonan_pemanggilan', 'surat_pemanggilan', 'template_pemanggilan'];
        $data = [];
        foreach ($tables as $table) {
            if (
                one(
                    ('SELECT COUNT(*) total FROM information_schema.tables WHERE '
                        . 'table_schema=DATABASE() AND table_name=?'),
                    [$table],
                )['total']
            ) {
                $data[$table] = all('SELECT * FROM `' . $table . '`');
            }
        }
        $snapshot = json_encode(
            $data,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        );
        if (file_put_contents($backup, $snapshot, LOCK_EX) === false) {
            throw new RuntimeException('Cadangan gagal ditulis; migrasi dibatalkan.');
        }
        echo 'Cadangan data: ' . basename($backup) . "\n";
    }
    db()->exec(file_get_contents(__DIR__ . '/../database/migrate-pemanggilan.sql'));
    echo ("Migrasi selesai. Data surat dipertahankan; redaksi dan format "
        . "cetak menggunakan print.php.\n");
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
