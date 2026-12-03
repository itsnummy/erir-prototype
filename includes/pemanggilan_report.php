<?php

function panggilanFormatTanggal(?string $value, bool $withTime = false): string
{
    if (!$value) {
        return '-';
    }
    $date = new DateTimeImmutable($value);
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return $date->format('j') .
        ' ' .
        $months[(int) $date->format('n') - 1] .
        ' ' .
        $date->format('Y') .
        ($withTime ? ', ' . $date->format('H:i') : '');
}
function panggilanComplete(array $r): bool
{
    return in_array($r['hasil_kehadiran'] ?? null, ['Hadir', 'Tidak Hadir'], true);
}
function panggilanMainStatus(array $r, ?string $now = null): string
{
    if (in_array($r['hasil_kehadiran'] ?? null, ['Hadir', 'Tidak Hadir'], true)) {
        return $r['hasil_kehadiran'];
    }
    if ($r['status_permohonan'] === 'Disetujui' &&
        new DateTimeImmutable($now ?? 'now') > new DateTimeImmutable(panggilanAttendanceWindow($r)['closes'])) {
        return 'Konfirmasi terlambat';
    }
    return $r['status_permohonan'] === 'Disetujui' ? 'Dalam proses' : 'Menunggu verifikasi';
}
function panggilanStatusPill(array $r): string
{
    $status = panggilanMainStatus($r);
    $class = match ($status) {
        'Hadir' => 'status-green',
        'Tidak Hadir', 'Konfirmasi terlambat' => 'status-red',
        'Dalam proses' => 'status-amber',
        default => 'status-gray',
    };
    return '<span class="pill panggilan-status ' . h($class) . '">' . h($status) . '</span>';
}
function panggilanWorkState(array $r, ?string $today = null): array
{
    $today = $today ?? date('Y-m-d');
    $status = panggilanMainStatus($r, $today . ' 23:59:59');
    if ($r['status_permohonan'] === 'Dibatalkan') {
        return [
            'key' => 'closed',
            'tab' => 'selesai',
            'label' => $status,
            'class' => 'status-gray',
        ];
    }
    if ($r['status_permohonan'] === 'Ditolak') {
        return ['key' => 'review', 'tab' => 'perlu', 'label' => $status, 'class' => 'status-gray'];
    }
    if ($r['status_permohonan'] === 'Diajukan') {
        return [
            'key' => 'review',
            'tab' => 'berjalan',
            'label' => $status,
            'class' => 'status-gray',
        ];
    }
    if (($r['hasil_kehadiran'] ?? '') === 'Hadir') {
        return [
            'key' => 'attended',
            'tab' => 'selesai',
            'label' => $status,
            'class' => 'status-green',
        ];
    }
    if (($r['hasil_kehadiran'] ?? '') === 'Tidak Hadir') {
        return ['key' => 'absent', 'tab' => 'selesai', 'label' => $status, 'class' => 'status-red'];
    }
    if (!panggilanDelivered($r)) {
        return [
            'key' => 'delivery',
            'tab' => 'perlu',
            'label' => $status,
            'class' => 'status-amber',
        ];
    }
    if (substr($r['waktu_pemanggilan'], 0, 10) > $today) {
        return [
            'key' => 'scheduled',
            'tab' => 'berjalan',
            'label' => $status,
            'class' => 'status-amber',
        ];
    }
    return [
        'key' => substr($r['waktu_pemanggilan'], 0, 10) === $today ? 'confirm' :
            ($today <= substr(panggilanAttendanceWindow($r)['closes'], 0, 10) ? 'confirm_late' : 'missed'),
        'tab' => 'perlu',
        'label' => $status,
        'class' => 'status-amber',
    ];
}
function panggilanCanConfirm(array $r, ?string $today = null): bool
{
    return ($r['status_surat'] ?? '') === 'Terbit' &&
        empty($r['hasil_kehadiran']) &&
        ($r['status_permohonan'] ?? '') === 'Disetujui' &&
        panggilanDelivered($r);
}
function panggilanReportTab(): string
{
    $tab = $_GET['tab'] ?? 'semua';
    return in_array($tab, ['perlu', 'berjalan', 'selesai', 'semua'], true) ? $tab : 'semua';
}
function panggilanReportTabRows(array $rows): array
{
    $tab = panggilanReportTab();
    return array_values(
        array_filter($rows, fn ($r) => $tab === 'semua' || $r['_work']['tab'] === $tab),
    );
}
function panggilanActionDeadline(array $r, ?string $today = null): array
{
    $today = $today ?? date('Y-m-d');
    $key = $r['_work']['key'];
    if (in_array($key, ['confirm', 'confirm_late'], true)) {
        return [
            'title' => $key === 'confirm' ? 'Pastikan kehadiran hari ini' : 'Segera konfirmasi kehadiran',
            'detail' => 'Konfirmasi tersedia tanpa batas tanggal. Reminder hari panggilan pukul 12.00 WIB.',
            'class' => $key === 'confirm' ? 'deadline-soon' : 'deadline-late',
        ];
    }
    if ($key === 'absent') {
        return [
            'title' =>
                (int) $r['tingkat'] === 1
                    ? (panggilanSuccessor($r)
                        ? 'Panggilan kedua sudah dibuat'
                        : 'Buat panggilan kedua (target H+1)')
                    : ((int) $r['tingkat'] === 2
                        ? 'Surat ketiga opsional oleh ER/IR'
                        : 'Proses kehadiran selesai'),
            'detail' =>
                'Berkas HO: ' .
                panggilanFormatTanggal($r['tanggal_tenggat']) .
                ' (H+3 hari kalender)',
            'class' => '',
        ];
    }
    if ($key === 'missed') {
        return [
            'title' => 'Konfirmasi terlambat',
            'detail' => 'Konfirmasi belum diisi setelah H+3; tetap dapat disimpan.',
            'class' => 'deadline-late',
        ];
    }
    if ($key === 'delivery') {
        return [
            'title' => 'Lengkapi bukti kirim',
            'detail' =>
                'Kirim berkas HO paling lambat ' . panggilanFormatTanggal($r['tanggal_tenggat']),
            'class' => '',
        ];
    }
    if ($key === 'scheduled') {
        return [
            'title' => 'Konfirmasi kehadiran tersedia',
            'detail' => 'Reminder ' . panggilanFormatTanggal($r['waktu_pemanggilan']) . ' pukul 12.00 WIB.',
            'class' => '',
        ];
    }
    return ['title' => '-', 'detail' => '', 'class' => ''];
}
function panggilanReportExportRows(array $rows): array
{
    $dates = [
        'created_at',
        'tanggal_surat',
        'tgl_terbit',
        'waktu_pemanggilan',
        'tanggal_reminder',
        'tanggal_tenggat',
        'tanggal_kirim',
        'waktu_hadir',
        'konfirmasi_at',
        'batas_konfirmasi',
        'tanggal_mangkir_mulai',
        'tanggal_mangkir_selesai',
        'cetak_dikonfirmasi_at',
        'pengiriman_dikonfirmasi_at',
        'ho_diterima_at',
    ];
    foreach ($rows as &$r) {
        foreach ($dates as $key) {
            $r[$key] = panggilanFormatTanggal(
                $r[$key] ?? null,
                in_array(
                    $key,
                    [
                        'created_at',
                        'waktu_hadir',
                        'konfirmasi_at',
                        'batas_konfirmasi',
                        'cetak_dikonfirmasi_at',
                        'pengiriman_dikonfirmasi_at',
                        'ho_diterima_at',
                    ],
                    true,
                ),
            );
        };
    }
    unset($r);
    return $rows;
}

function panggilanNotificationHtml(string $body): string
{
    return preg_replace(
        [
            '/index\.php\?page=laporan_pemanggilan&amp;tab=semua#konfirmasi-(\d+)/',
            ('/(?:Lihat Detail: )?index\.php\?page='
                . 'laporan_pemanggilan&amp;detail=(\d+)&amp;tampilkan=1/'),
            '/index\.php\?page=pemanggilan&amp;lanjut=(\d+)/',
        ],
        [
            ('<a href="index.php?page=laporan_pemanggilan&amp;tab='
                . 'semua#konfirmasi-$1">Konfirmasi sekarang</a>'),
            ('<a href="index.php?page=laporan_pemanggilan&amp;detail='
                . '$1&amp;tampilkan=1">Lihat Detail</a>'),
            '<a href="index.php?page=pemanggilan&amp;lanjut=$1">Buat Panggilan Kedua</a>',
        ],
        nl2br(h($body)),
    );
}
