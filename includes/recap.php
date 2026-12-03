<?php

require_once __DIR__ . '/warning_report.php';
function recapColumns(bool $warningReport = false): array
{
    $columns = [
        'no_surat' => 'Nomor Surat',
        'nik' => 'NIK',
        'nama' => 'Nama',
        'cabang_dept' => 'Cab/Dept',
        'jabatan' => 'Jabatan',
        'tgl_terima' => 'Tanggal Terima',
        'jenis_surat' => 'Jenis ST/SP',
        'periode' => 'Masa Berlaku',
        'points' => 'Keterangan',
        'pasal' => 'Pasal PP',
        'isi_pasal' => 'Isi Pasal',
        'kode_tiket' => 'Nomor Tiket',
        'nama_cabang' => 'Cabang',
        'nama_dept' => 'Departemen',
        'tgl_mulai' => 'Mulai Berlaku',
        'tgl_selesai' => 'Selesai Berlaku',
        'tgl_pengajuan' => 'Tanggal Pengajuan',
        'tgl_diproses' => 'Tanggal Proses ER/IR',
        'tgl_simpan_kirim' => 'Tanggal Kirim ke Cabang',
        'cetak_dikonfirmasi' => 'Tanggal Konfirmasi Cetak',
        'cetak_oleh' => 'Dikonfirmasi Dicetak Oleh',
        'status_tiket' => 'Status',
        'status_surat' => 'Status Surat',
        'tgl_kejadian' => 'Tanggal Kejadian',
        'ket_pemohon' => 'Keterangan Pemohon',
        'pemohon' => 'Nama Pemohon',
        'tgl_terbit' => 'Tanggal Terbit',
        'cc_kepada' => 'Tembusan',
        'nama_atasan' => 'Atasan',
        'bukti_pendukung' => 'Lampiran Pendukung',
    ];
    if ($warningReport) {
        $columns['status_tiket'] = 'Status Proses';
        $columns =
            array_slice($columns, 0, 8, true) + ['status_berlaku' => 'Status Berlaku'] +
            array_slice($columns, 8, null, true);
    }
    return $columns;
}
function recapSelection(array $rows, array $input, bool $warningReport = false): array
{
    $ids = is_array($input['selected'] ?? null)
        ? array_map('strval', array_filter($input['selected'], 'is_scalar'))
        : [];
    $requested = is_array($input['columns'] ?? null)
        ? array_filter($input['columns'], 'is_string')
        : [];
    $columns = array_intersect_key(recapColumns($warningReport), array_flip($requested));
    $rows = array_values(
        array_filter($rows, fn ($r) => in_array((string) $r['id_tiket'], $ids, true)),
    );
    return [$rows, $columns];
}
function recapValue(array $r, string $key, array $points, array $articles): string
{
    $sid = (int) $r['id_surat'];
    $ps = $points[$sid] ?? [];
    $as = $articles[$sid] ?? [];
    return match ($key) {
        'cabang_dept' => ($r['nama_cabang'] ?? '') . ' / ' . ($r['nama_dept'] ?? ''),
        'periode' => ($r['tgl_mulai'] ?: '-') . ' s.d. ' . ($r['tgl_selesai'] ?: '-'),
        'status_berlaku' => warningReportValidityOptions()[warningReportValidity($r)],
        'points' => implode(
            "\n",
            array_map(fn ($p, $i) => $i + 1 . '. ' . $p['isi_pelanggaran'], $ps, array_keys($ps)),
        ),
        'pasal' => implode(
            "\n",
            array_map(fn ($a) => $a['nomor_pasal'] . ' ayat ' . $a['poin_ayat'], $as),
        ),
        'isi_pasal' => implode("\n", array_column($as, 'isi_ayat')),
        'bukti_pendukung' => empty($r[$key]) ? 'Tidak ada' : 'Terlampir',
        default => (string) ($r[$key] ?? ''),
    };
}
