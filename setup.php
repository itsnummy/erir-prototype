<?php

require 'config.php';
try {
    $users = [
        ['erir', 'ER/IR Administrator', 'erir@example.local', 'ERIR', null],
        ['cabang', 'Pemohon Jakarta', 'cabang@example.local', 'CABANG', 'JKT'],
        ['pimpinan', 'Kepala Cabang', 'pimpinan@example.local', 'PIMPINAN', 'JKT'],
        ['bandung', 'Pemohon Bandung', 'bandung@example.local', 'CABANG', 'BDG'],
        ['cabang_jakarta', 'Cabang Jakarta', 'cabang_jakarta@example.local', 'CABANG', 'JKT'],
        ['cabang_bandung', 'Cabang Bandung', 'cabang_bandung@example.local', 'CABANG', 'BDG'],
        ['cabang_depok', 'Cabang Depok', 'cabang_depok@example.local', 'CABANG', 'DPK'],
    ];
    foreach ($users as $u) {
        q(
            ('INSERT INTO users(username,password_hash,nama,email,role,kode_cabang) '
                . 'VALUES(?,?,?,?,?,?) ON DUPLICATE KEY UPDATE '
                . ('nama=VALUES(nama),email=VALUES(email),role=VALUES(role),'
                    . 'kode_cabang=VALUES(kode_cabang)')),
            [$u[0], password_hash('Demo123!', PASSWORD_DEFAULT), $u[1], $u[2], $u[3], $u[4]],
        );
    }
    echo ('<h2>Setup demo berhasil</h2><p>Password semua akun demo: <b>Demo123!</b>'
        . '</p><table><tr><th>Username</th><th>Nama</th><th>Peran</th><th>Cabang</th>'
        . '</tr>');
    foreach ($users as $u) {
        echo '<tr><td>' .
            h($u[0]) .
            '</td><td>' .
            h($u[1]) .
            '</td><td>' .
            h($u[3]) .
            '</td><td>' .
            h($u[4] ?? 'Semua') .
            '</td></tr>';
    }
    echo ('</table><p><a href="index.php">Masuk aplikasi</a></p><p><b>Penting:</b> '
        . 'hapus/rename setup.php setelah selesai. Jangan gunakan data sensitif '
        . 'sungguhan.</p>');
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Pastikan import database/erir.sql ke phpMyAdmin dan cek config.php. Error: ' .
        htmlspecialchars($e->getMessage());
}
