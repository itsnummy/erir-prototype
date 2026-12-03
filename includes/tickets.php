<?php

require_once __DIR__ . '/request_tabs.php';
require_once __DIR__ . '/warning_report.php';
function ticketRows(bool $actionableOnly = false, string $mode = 'rows'): array
{
    $where = [];
    $args = [];
    $requestList = $actionableOnly && er();
    $branchReport = !er() && in_array($_GET['page'] ?? '', ['riwayat', 'riwayat_export'], true);
    $tabSql = $branchReport ? branchWarningTabSql() : erirWarningTabSql();
    if ($requestList) {
        $where[] =
            ("(identity_history.id_riwayat_nik IS NULL OR "
                . "(identity_history.status_nik='Aktif' AND identity_history.nik=k.nik))");
    }
    if (($requestList || $branchReport) && $mode !== 'tabs' && erirRequestTab() !== 'semua') {
        if ($requestList && erirRequestTab() === 'diterima') {
            $where[] = "t.status_tiket='Diterima'";
        } else {
            $where[] = '(' . $tabSql . ')=?';
            $args[] = erirRequestTab();
        }
    }
    $order = $actionableOnly && er() ? 't.tgl_pengajuan DESC,t.id_tiket DESC' : 't.id_tiket DESC';
    if ($requestList && erirRequestTab() === 'diterima') {
        $order = 't.tgl_terima DESC,t.id_tiket DESC';
    }
    if ($branchReport) {
        $order = branchWarningOrderSql();
    }
    if (!canAccessEmployeeBranches()) {
        $where[] = 'k.kode_cabang=?';
        $args[] = me()['kode_cabang'];
    }
    $keywordExpr =
        ('(t.kode_tiket LIKE ? OR k.nama LIKE ? OR k.nik LIKE ? OR s.no_surat LIKE ? '
            . 'OR EXISTS (SELECT 1 FROM riwayat_nik_karyawan rn WHERE rn.nik_ktp=k.nik_ktp '
            . 'AND (rn.nik LIKE ? OR rn.nama LIKE ?)))');
    $map = [
        'keyword' => $keywordExpr,
        'jabatan' => 'k.jabatan=?',
        'departemen' => 'k.kode_dept=?',
        'jenis' => 's.id_jenis_surat=?',
        'status' => 't.status_tiket=?',
        'cabang' => 'k.kode_cabang=?',
        'tahun' => 'YEAR(t.tgl_pengajuan)=?',
        'dari' => 'DATE(t.tgl_pengajuan)>=?',
        'sampai' => 'DATE(t.tgl_pengajuan)<=?',
    ];
    foreach ($map as $key => $expr) {
        $v = trim($_GET[$key] ?? '');
        if ($v !== '') {
            $where[] = $expr;
            if ($key === 'keyword') {
                array_push($args, ...array_fill(0, 6, '%' . $v . '%'));
            } else {
                $args[] = $v;
            }
        }
    }
    $validity = trim($_GET['status_berlaku'] ?? '');
    if (in_array($validity, ['aktif', 'tidak_aktif'], true)) {
        $active =
            ("COALESCE((s.status_surat IN ('Terbit','Revisi') AND "
                . "s.tgl_mulai<=? AND s.tgl_selesai>=?),0)=1");
        $where[] = $validity === 'aktif' ? '(' . $active . ')' : 'NOT (' . $active . ')';
        $today = date('Y-m-d');
        array_push($args, $today, $today);
    }
    if (
        er() &&
        in_array($_GET['page'] ?? '', ['laporan', 'export'], true) &&
        isset(warningReportValidityOptions()[$validity])
    ) {
        [$validitySql, $validityArgs] = warningReportValidityFilter($validity);
        $where[] = $validitySql;
        array_push($args, ...$validityArgs);
    }
    $from =
        (' FROM transaksi_permohonan t JOIN karyawan k ON k.nik_ktp=t.nik_terlapor '
            . 'LEFT JOIN riwayat_nik_karyawan identity_history ON '
            . 'identity_history.id_riwayat_nik=t.id_riwayat_nik JOIN cabang c ON '
            . 'c.kode_cabang=k.kode_cabang JOIN departemen d ON d.kode_dept=k.kode_dept '
            . 'LEFT JOIN surat_peringatan s ON s.id_tiket=t.id_tiket LEFT JOIN jenis_surat '
            . 'j ON j.id_jenis_surat=s.id_jenis_surat ') .
        ($where ? 'WHERE ' . implode(' AND ', $where) : '');
    if ($mode === 'tabs') {
        return erirRequestCounts(
            all(
                'SELECT ' . $tabSql . ' work_tab,COUNT(*) total' .
                    ($requestList ? ",SUM(t.status_tiket='Diterima') received_total" : '') .
                    $from . ' GROUP BY work_tab',
                $args,
            ),
            $requestList,
        );
    }
    if ($mode === 'count') {
        return one('SELECT COUNT(*) total' . $from, $args) ?? ['total' => 0];
    }
    if ($mode === 'stats') {
        return one(
            ("SELECT COUNT(*) total,COALESCE(SUM(t.status_tiket='Belum Diproses'),0) "
                . "pending,COALESCE(SUM(t.status_tiket='Pengajuan TTD'),0) "
                . "hardcopy,COALESCE(SUM(t.status_tiket='Diterima'),0) received") .
                $from,
            $args,
        ) ?? [];
    }
    $pageNo = max(1, (int) ($_GET['page_no'] ?? 1));
    $offset = ($pageNo - 1) * 50;
    return all(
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
                . 'nik,k.kode_cabang,k.kode_dept,k.jabatan,k.atasan,(SELECT a.nama FROM '
                . 'karyawan a WHERE a.nik_ktp=k.atasan) nama_atasan,(SELECT u.nama FROM users '
                . 'u WHERE u.id_user=t.id_user_pemohon) '
                . 'pemohon,c.nama_cabang,d.nama_dept,s.tgl_terbit,s.cc_kepada,s.id_surat,CASE '
                . 'WHEN t.tgl_simpan_kirim IS NULL THEN NULL ELSE s.no_surat END '
                . 'no_surat,s.status_surat,s.tgl_mulai,s.tgl_selesai,j.jenis_surat') .
            $from .
            ' ORDER BY ' .
            $order .
            ' LIMIT 50 OFFSET ' .
            $offset,
        $args,
    );
}
