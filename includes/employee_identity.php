<?php

function nextEmployeeIdentity(): array
{
    $nik =
        (int) (one(
            ("SELECT MAX(CAST(SUBSTRING(nik,2) AS UNSIGNED)) n FROM karyawan "
                . "WHERE nik REGEXP '^K[0-9]+$'"),
        )['n'] ?? 0) + 1;
    $ktp = max(
        3000000,
        (int) (one(
            ("SELECT MAX(CAST(nik_ktp AS UNSIGNED)) n FROM karyawan WHERE "
                . "nik_ktp REGEXP '^3[0-9]{6}$'"),
        )['n'] ?? 2999999) + 1,
    );
    while (one('SELECT nik_ktp FROM karyawan WHERE nik_ktp=?', [(string) $ktp])) {
        $ktp++;
    }
    return [
        'nik_ktp' => (string) $ktp,
        'nik' => 'K' . str_pad((string) $nik, 4, '0', STR_PAD_LEFT),
    ];
}
