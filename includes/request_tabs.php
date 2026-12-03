<?php

function erirRequestTab(): string
{
    $default = in_array($_GET['page'] ?? '', ['riwayat', 'riwayat_export'], true)
        ? 'semua'
        : 'perlu';
    $tab = $_GET['tab'] ?? $default;
    $options = ['perlu', 'berjalan', 'selesai', 'semua'];
    if (($_GET['page'] ?? '') === 'surat') {
        $options[] = 'diterima';
    }
    return in_array($tab, $options, true) ? $tab : $default;
}
function erirWarningTabSql(): string
{
    $closed =
        ("(t.status_tiket IN ('Diterima','Dibatalkan') OR "
            . "COALESCE(s.status_surat='Dibatalkan',0))");
    $printed =
        ("EXISTS(SELECT 1 FROM audit_log printed WHERE "
            . "printed.entitas='transaksi_permohonan' AND printed.id_entitas=t.id_tiket "
            . "AND printed.aksi='KONFIRMASI_CETAK' AND printed.id>COALESCE((SELECT "
            . "MAX(sent.id) FROM audit_log sent WHERE sent.entitas='surat_peringatan' AND "
            . "sent.id_entitas=s.id_surat AND sent.aksi='send_letter'),0))");
    $needs = "(t.status_tiket IN ('Belum Diproses','Diproses') OR "
        . "(t.status_tiket='Pengajuan TTD' AND t.tgl_simpan_kirim IS NOT "
            . "NULL AND $printed))";
    return "CASE WHEN $closed THEN 'selesai' WHEN $needs THEN 'perlu' ELSE 'berjalan' END";
}
function erirSummonsTabSql(): string
{
    $closed =
        ("(p.status_permohonan='Dibatalkan' OR (p.status_permohonan='Disetujui' AND "
            . "p.hasil_kehadiran IN ('Hadir','Tidak Hadir') AND p.ho_diterima_at IS NOT "
            . "NULL))");
    $needs =
        ("(p.status_permohonan='Diajukan' OR (p.status_permohonan='Disetujui' AND "
            . "p.pengiriman_dikonfirmasi_at IS NOT NULL AND p.ho_diterima_at IS NULL))");
    return "CASE WHEN $closed THEN 'selesai' WHEN $needs THEN 'perlu' ELSE 'berjalan' END";
}
function erirRequestCounts(array $groups, bool $includeReceived = false): array
{
    $counts = ['perlu' => 0, 'berjalan' => 0, 'selesai' => 0, 'semua' => 0];
    if ($includeReceived) {
        $counts['diterima'] = 0;
    }
    foreach ($groups as $group) {
        $counts[$group['work_tab']] = (int) $group['total'];
        $counts['semua'] += (int) $group['total'];
        if ($includeReceived) {
            $counts['diterima'] += (int) ($group['received_total'] ?? 0);
        }
    }
    return $counts;
}

function branchWarningTabSql(): string
{
    $closed =
        ("(t.status_tiket IN ('Diterima','Dibatalkan') OR "
            . "COALESCE(s.status_surat='Dibatalkan',0) OR (s.tgl_selesai IS NOT NULL AND "
            . "s.tgl_selesai<CURDATE()))");
    $printed =
        ("EXISTS(SELECT 1 FROM audit_log printed WHERE "
            . "printed.entitas='transaksi_permohonan' AND printed.id_entitas=t.id_tiket "
            . "AND printed.aksi='KONFIRMASI_CETAK' AND printed.id>COALESCE((SELECT "
            . "MAX(sent.id) FROM audit_log sent WHERE sent.entitas='surat_peringatan' AND "
            . "sent.id_entitas=s.id_surat AND sent.aksi='send_letter'),0))");
    $needs = "(t.status_tiket='Pengajuan TTD' AND s.status_surat='Terbit' AND "
        . "t.tgl_simpan_kirim IS NOT NULL AND NOT $printed)";
    return "CASE WHEN $closed THEN 'selesai' WHEN $needs THEN 'perlu' ELSE 'berjalan' END";
}
function branchWarningOrderSql(): string
{
    return 'CASE (' .
        branchWarningTabSql() .
        (") WHEN 'perlu' THEN 0 WHEN 'berjalan' THEN 1 ELSE 2 END,"
            . "t.tgl_pengajuan DESC,t.id_tiket DESC");
}
