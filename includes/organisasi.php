<?php

function employeeOrganization(array $employee): array
{
    $head =
        ($employee['kode_cabang'] ?? '') === 'HO'
            ? one(
                ('SELECT h.* FROM departemen d JOIN karyawan h ON '
                    . 'h.nik_ktp=d.nik_kepala_departemen WHERE d.kode_dept=?'),
                [$employee['kode_dept']],
            )
            : one(
                ('SELECT h.* FROM cabang c JOIN karyawan h ON h.nik_ktp='
                    . 'c.nik_kepala_cabang WHERE c.kode_cabang=?'),
                [$employee['kode_cabang']],
            );
    $manager = !empty($employee['atasan'])
        ? one('SELECT * FROM karyawan WHERE nik_ktp=?', [$employee['atasan']])
        : null;
    if ($head && $head['nik_ktp'] === $employee['nik_ktp']) {
        $head = $manager;
    }
    $unit = one('SELECT * FROM cabang WHERE kode_cabang=?', [$employee['kode_cabang']]);
    if (!$head) {
        throw new RuntimeException(
            ('Pejabat penandatangan unit belum ditetapkan. Hubungi ER/IR '
                . 'untuk melengkapi relasi organisasi.'),
        );
    }
    return [
        'nama_penandatangan' => $head['nama'],
        'jabatan_penandatangan' => $head['jabatan'],
        'tempat_pemanggilan' => $unit['nama_cabang'],
        'kota_surat' => $unit['kota'] ?: $unit['nama_cabang'],
        'alamat_surat' => $employee['alamat'] ?? '',
        'nama_atasan' => $manager['nama'] ?? '',
        'nik_atasan' => $manager['nik'] ?? '',
        'jabatan_atasan' => $manager['jabatan'] ?? '',
        'hari_kerja' => $employee['kode_cabang'] === 'HO' ? 5 : 6,
    ];
}
