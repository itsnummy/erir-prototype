<?php

if (
    $page === 'riwayat' &&
    isset($_GET['id']) &&
    (!is_scalar($_GET['id']) || !ctype_digit((string) $_GET['id']) || (int) $_GET['id'] < 1)
) {
    http_response_code(404);
    exit('Tiket tidak ditemukan atau akses ditolak.');
}
$filter = trim($_GET['keyword'] ?? '');
$types = all('SELECT * FROM jenis_surat ORDER BY id_jenis_surat');
$emps =
    $page === 'permohonan'
        ? all(
            ('SELECT k.*,c.nama_cabang,d.nama_dept FROM karyawan k JOIN cabang c '
                . 'USING(kode_cabang) JOIN departemen d USING(kode_dept) ') .
                (!canAccessEmployeeBranches()
                    ? 'WHERE k.kode_cabang=' . db()->quote(me()['kode_cabang'])
                    : '') .
                ' ORDER BY nama',
        )
        : [];
require_once __DIR__ . '/tickets.php';
if ($page === 'permohonan') {
    require_once __DIR__ . '/organisasi.php';
    foreach ($emps as &$employee) {
        try {
            $employee = array_replace($employee, employeeOrganization($employee));
        } catch (RuntimeException $e) {
        }
    }
    unset($employee);
}

$actionableOnly = $page === 'surat' && er();
$activeRequestTab = erirRequestTab();
$requestTabCounts =
    ($actionableOnly || ($page === 'riwayat' && !er())) && empty($_GET['id'])
        ? ticketRows($actionableOnly, 'tabs')
        : [];
$isTicketList =
    in_array($page, ['surat', 'riwayat', 'laporan', 'export', 'riwayat_export'], true) &&
    empty($_GET['id']);
$ticketTotal = $isTicketList ? (int) ticketRows($actionableOnly, 'count')['total'] : 0;
$pageCount = max(1, (int) ceil($ticketTotal / 50));
$_GET['page_no'] = $isTicketList
    ? min($pageCount, max(1, (int) ($_GET['page_no'] ?? 1)))
    : max(1, (int) ($_GET['page_no'] ?? 1));
$rows = $isTicketList ? ticketRows($actionableOnly) : [];
$dashboardStats = $page === 'dashboard' ? ticketRows(false, 'stats') : [];
if ($page === 'export') {
    if (!er()) {
        http_response_code(403);
        exit('Halaman khusus ER/IR.');
    }
    require __DIR__ . '/recap_export.php';
    exit();
}
if ($page === 'riwayat_export') {
    if (er()) {
        http_response_code(403);
        exit('Halaman rekap khusus cabang.');
    }
    require __DIR__ . '/recap_export.php';
    exit();
}
$record = null;
if (
    in_array($page, ['surat', 'print', 'laporan', 'riwayat'], true) &&
    isset($_GET['id']) &&
    ctype_digit((string) $_GET['id']) &&
    (int) $_GET['id'] > 0
) {
    $record = one(
        ('SELECT t.*,(SELECT COUNT(*) FROM riwayat_perubahan_surat rev WHERE '
            . 'rev.id_surat=s.id_surat) jumlah_revisi,(SELECT a.waktu FROM audit_log a '
            . 'WHERE a.entitas="transaksi_permohonan" AND a.id_entitas=t.id_tiket AND '
            . 'a.aksi="KONFIRMASI_CETAK" AND a.id>COALESCE((SELECT MAX(sent.id) FROM '
            . 'audit_log sent WHERE sent.entitas="surat_peringatan" AND '
            . 'sent.id_entitas=s.id_surat AND sent.aksi="send_letter"),0) ORDER BY a.id '
            . 'LIMIT 1) cetak_dikonfirmasi,(SELECT a.detail FROM audit_log a WHERE '
            . 'a.entitas="transaksi_permohonan" AND a.id_entitas=t.id_tiket AND '
            . 'a.aksi="KONFIRMASI_CETAK" AND a.id>COALESCE((SELECT MAX(sent.id) FROM '
            . 'audit_log sent WHERE sent.entitas="surat_peringatan" AND '
            . 'sent.id_entitas=s.id_surat AND sent.aksi="send_letter"),0) ORDER BY a.id '
            . 'LIMIT 1) cetak_oleh,(SELECT MAX(a.id) FROM audit_log a WHERE '
            . 'a.entitas="transaksi_permohonan" AND a.id_entitas=t.id_tiket AND '
            . 'a.aksi="BUKA_CETAK" AND a.id>COALESCE((SELECT MAX(sent.id) FROM audit_log '
            . 'sent WHERE sent.entitas="surat_peringatan" AND sent.id_entitas=s.id_surat '
            . 'AND sent.aksi="send_letter"),0) AND a.id_user=') .
            (int) me()['id_user'] .
            (') cetak_dibuka,COALESCE(identity_history.nama,k.nama) '
                . 'nama,COALESCE(identity_history.nik,k.nik) '
                . 'nik,k.nik_ktp,k.kode_cabang,k.kode_dept,k.jabatan,k.atasan,(SELECT a.nama '
                . 'FROM karyawan a WHERE a.nik_ktp=k.atasan) '
                . ('nama_atasan,c.nama_cabang,d.nama_dept,s.id_surat,s.id_jenis_surat,'
                    . 's.no_surat,s.no_urut,s.bulan_surat,s.tahun_surat,s.tgl_terbit,s.tgl_mulai,'
                    . 's.tgl_selesai,s.status_surat,s.cc_kepada,j.nama_ket,j.jenis_surat,u.nama '
                    . 'pemohon FROM transaksi_permohonan t JOIN karyawan k ON k.nik_ktp='
                    . 't.nik_terlapor LEFT JOIN riwayat_nik_karyawan identity_history ON '
                    . 'identity_history.id_riwayat_nik=t.id_riwayat_nik JOIN cabang c ON '
                    . 'c.kode_cabang=k.kode_cabang JOIN departemen d ON d.kode_dept=k.kode_dept '
                    . 'JOIN users u ON u.id_user=t.id_user_pemohon LEFT JOIN surat_peringatan s ON '
                    . 's.id_tiket=t.id_tiket LEFT JOIN jenis_surat j ON j.id_jenis_surat='
                    . 's.id_jenis_surat WHERE t.id_tiket=?')),
        [(int) ($_GET['id'] ?? 0)],
    );
    if (!$record || !canSee($record)) {
        http_response_code(404);
        exit('Tiket tidak ditemukan atau akses ditolak.');
    }
}
if ($page === 'riwayat' && isset($_GET['id']) && !$record) {
    http_response_code(404);
    exit('Tiket tidak ditemukan atau akses ditolak.');
}
if ($page === 'print' && !$record) {
    http_response_code(400);
    die('Silakan pilih tiket surat terlebih dahulu dari menu Cetak SP atau Laporan.');
}
