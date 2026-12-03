<?php

require_once __DIR__ . '/pemanggilan_workflow.php';
require_once __DIR__ . '/pemanggilan_letter.php';
require_once __DIR__ . '/pemanggilan_report.php';
function panggilanSchemaReady(): bool
{
    static $ready = null;
    return $ready ??=
        (int) one(
            ("SELECT COUNT(*) n FROM information_schema.COLUMNS WHERE "
                . "TABLE_SCHEMA=DATABASE() AND ((TABLE_NAME='permohonan_pemanggilan' AND "
                . "COLUMN_NAME='versi_alur') OR (TABLE_NAME IN "
                . "('karyawan','riwayat_nik_karyawan') AND COLUMN_NAME='atasan'))"),
        )['n'] === 3;
}
function panggilanActiveEmployeeSql(): string
{
    // Master is current for legacy employees without NIK history yet.
    return ("(NOT EXISTS(SELECT 1 FROM riwayat_nik_karyawan rn WHERE "
        . "rn.nik_ktp=k.nik_ktp) OR EXISTS(SELECT 1 FROM riwayat_nik_karyawan rn WHERE "
        . "rn.nik_ktp=k.nik_ktp AND rn.nik=k.nik AND rn.status_nik='Aktif'))");
}
function panggilanTanggalMangkir(string $awal, string $akhir): array
{
    foreach ([$awal, $akhir] as $value) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            throw new Exception(
                'Tanggal mangkir mulai dan selesai wajib diisi dengan tanggal yang valid.',
            );
        }
    }
    if ($akhir < $awal) {
        throw new Exception('Tanggal selesai mangkir tidak boleh sebelum tanggal mulai.');
    }
    return [$awal, $akhir];
}
function panggilanHariTanggal(string $time): string
{
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return $days[(int) date('w', strtotime($time))] . ', ' . date('d/m/Y', strtotime($time));
}
function panggilanAccess(array $r): bool
{
    return canSee($r);
}
function panggilanRecord($id): ?array
{
    if (!is_scalar($id) || !ctype_digit((string) $id) || (int) $id < 1) {
        return null;
    }
    $r = one(
        ('SELECT p.*,s.no_surat,s.status_surat,s.tgl_terbit FROM '
            . 'permohonan_pemanggilan p LEFT JOIN surat_pemanggilan s USING(id_permohonan) '
            . 'WHERE p.id_permohonan=?'),
        [(int) $id],
    );
    return $r && panggilanAccess($r) ? $r : null;
}
function panggilanRows(string $identity = ''): array
{
    $where = [];
    $args = [];
    if (!canAccessEmployeeBranches()) {
        $where[] = 'p.kode_cabang=?';
        $args[] = me()['kode_cabang'];
    }
    if ($identity !== '') {
        $where[] = 'p.nik_ktp=?';
        $args[] = $identity;
    }
    return all(
        ('SELECT p.*,s.no_surat,s.status_surat,s.tgl_terbit FROM '
            . 'permohonan_pemanggilan p LEFT JOIN surat_pemanggilan s USING(id_permohonan)') .
            ($where ? ' WHERE ' . implode(' AND ', $where) : '') .
            ' ORDER BY p.id_permohonan DESC',
        $args,
    );
}
function panggilanPrevious(array $k, int $level): ?array
{
    return one(
        ("SELECT p.*,s.no_surat FROM permohonan_pemanggilan p JOIN surat_pemanggilan "
            . "s USING(id_permohonan) WHERE p.nik_ktp=? AND p.nik=? AND p.tingkat=? AND "
            . "p.status_permohonan='Disetujui' AND s.status_surat='Terbit' ORDER BY "
            . "p.id_permohonan DESC LIMIT 1 FOR UPDATE"),
        [$k['nik_ktp'], $k['nik'], $level - 1],
    );
}
function panggilanReportColumns(): array
{
    return [
        'kode_tiket' => 'Tiket',
        'no_surat' => 'Nomor Surat',
        'nik' => 'NIK',
        'nama' => 'Nama Karyawan',
        'nama_cabang' => 'Cabang / HO',
        'jabatan' => 'Jabatan',
        'jenis_pemanggilan' => 'Tingkat',
        'status_proses' => 'Status',
        'created_at' => 'Tanggal Pengajuan',
        'tanggal_surat' => 'Tanggal Kirim pada Surat',
        'tgl_terbit' => 'Tanggal Terbit',
        'waktu_pemanggilan' => 'Tanggal Panggilan',
        'tanggal_reminder' => 'Target Konfirmasi (hari H)',
        'batas_konfirmasi' => 'Target Eskalasi Kehadiran (H+3, tidak mengunci)',
        'konfirmasi_terlambat' => 'Input Konfirmasi Terlambat',
        'tanggal_tenggat' => 'Tenggat Kirim Berkas HO (H+3 hari kalender)',
        'tanggal_kirim' => 'Tanggal Kirim Surat',
        'cetak_dikonfirmasi_at' => 'Waktu Konfirmasi Cetak',
        'pengiriman_dikonfirmasi_at' => 'Waktu Unggah Bukti Kirim',
        'ho_diterima_at' => 'Berkas Diterima HO',
        'hasil_kehadiran' => 'Hasil Kehadiran',
        'konfirmasi_at' => 'Waktu Konfirmasi Kehadiran',
        'waktu_hadir' => 'Waktu Hadir Aktual',
        'tempat_pemanggilan' => 'Unit Pemanggil',
        'tanggal_mangkir_mulai' => 'Tanggal Mulai Ketidakhadiran',
        'tanggal_mangkir_selesai' => 'Tanggal Akhir Ketidakhadiran',
        'alasan_pemanggilan' => 'Keterangan Permohonan',
        'nama_penandatangan' => 'Penandatangan',
        'jabatan_penandatangan' => 'Jabatan Penandatangan',
        'catatan_validasi' => 'Catatan Validasi',
    ];
}
function panggilanReportRows(): array
{
    $where = [];
    $args = [];
    if (!canAccessEmployeeBranches()) {
        $where[] = 'p.kode_cabang=?';
        $args[] = me()['kode_cabang'];
    }
    $keyword = trim($_GET['keyword'] ?? '');
    if ($keyword !== '') {
        $where[] =
            ("(p.nama LIKE ? OR p.nik LIKE ? OR CONCAT('PG-',p.id_permohonan) LIKE ? OR "
                . "s.no_surat LIKE ? OR EXISTS(SELECT 1 FROM riwayat_nik_karyawan r WHERE "
                . "r.nik_ktp=p.nik_ktp AND r.nik LIKE ?))");
        array_push($args, ...array_fill(0, 5, '%' . $keyword . '%'));
    }
    $filters = [
        'tingkat' => 'p.tingkat=?',
        'jabatan' => 'p.jabatan=?',
        'departemen' =>
            'EXISTS(SELECT 1 FROM karyawan k WHERE k.nik_ktp=p.nik_ktp AND k.kode_dept=?)',
        'tahun' => 'YEAR(p.created_at)=?',
        'dari' => 'DATE(p.created_at)>=?',
        'sampai' => 'DATE(p.created_at)<=?',
    ];
    $filters['cabang'] = 'p.kode_cabang=?';
    foreach ($filters as $key => $clause) {
        $value = trim($_GET[$key] ?? '');
        if ($value !== '') {
            $where[] = $clause;
            $args[] = $value;
        }
    }
    $rows = all(
        ("SELECT p.*,s.id_surat,s.no_surat,s.status_surat,s.tgl_terbit,(SELECT "
            . "next.id_permohonan FROM permohonan_pemanggilan next WHERE "
            . "next.id_permohonan_sebelumnya=p.id_permohonan AND next.tingkat=p.tingkat+1 "
            . "ORDER BY next.id_permohonan LIMIT 1) "
            . "id_permohonan_lanjutan,CONCAT('PG-',p.id_permohonan) "
            . "kode_tiket,CONCAT('Pemanggilan ',p.tingkat) jenis_pemanggilan FROM "
            . "permohonan_pemanggilan p LEFT JOIN surat_pemanggilan s USING(id_permohonan)") .
            ($where ? ' WHERE ' . implode(' AND ', $where) : '') .
            ' ORDER BY p.id_permohonan DESC',
        $args,
    );
    $deliveryFiles = [];
    if ($rows) {
        $ids = array_column($rows, 'id_permohonan');
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        foreach (all(
            ("SELECT * FROM lampiran_pemanggilan WHERE id_permohonan IN ($placeholders) "
                . "AND jenis IN ('Scan surat bertanda tangan','Bukti kirim pos') ORDER BY id_lampiran"),
            $ids,
        ) as $file) {
            $deliveryFiles[$file['id_permohonan']][] = $file;
        }
    }
    $confirmed = array_column(
        all(
            ("SELECT id_permohonan,MAX(created_at) konfirmasi_at FROM "
                . "aktivitas_pemanggilan WHERE jenis='KEHADIRAN' GROUP BY id_permohonan"),
        ),
        'konfirmasi_at',
        'id_permohonan',
    );
    foreach ($rows as &$r) {
        $r['_delivery_files'] = panggilanDeliveryFiles($r, $deliveryFiles[$r['id_permohonan']] ?? []);
        $d = panggilanDeadlines($r);
        $r['_work'] = panggilanWorkState($r);
        $r['status_proses'] = panggilanMainStatus($r);
        $r['tanggal_reminder'] = $d['reminder'];
        $r['tanggal_tenggat'] = $d['tenggat'];
        $r['konfirmasi_at'] = $confirmed[$r['id_permohonan']] ?? null;
        $r['batas_konfirmasi'] = panggilanAttendanceWindow($r)['closes'];
        $r['konfirmasi_terlambat'] = $r['konfirmasi_at']
            ? (substr($r['konfirmasi_at'], 0, 10) > substr($r['waktu_pemanggilan'], 0, 10) ? 'Ya' : 'Tidak')
            : 'Belum dikonfirmasi';
        $r['no_surat'] = $r['no_surat'] ?: 'Belum bernomor';
    }
    unset($r);
    $rank = ['perlu' => 0, 'berjalan' => 1, 'selesai' => 2];
    usort(
        $rows,
        fn ($a, $b) => [
            $rank[$a['_work']['tab']],
            $a['_work']['key'] === 'absent' ? $a['tanggal_tenggat'] : $a['tanggal_reminder'],
            -(int) $a['id_permohonan'],
        ] <=> [
            $rank[$b['_work']['tab']],
            $b['_work']['key'] === 'absent' ? $b['tanggal_tenggat'] : $b['tanggal_reminder'],
            -(int) $b['id_permohonan'],
        ],
    );
    $status = trim($_GET['status'] ?? '');
    if (in_array($status, ['Menunggu verifikasi', 'Dalam proses', 'Hadir', 'Tidak Hadir', 'Konfirmasi terlambat'], true)) {
        $rows = array_values(array_filter($rows, fn ($r) => $r['status_proses'] === $status));
    }
    return $rows;
}
