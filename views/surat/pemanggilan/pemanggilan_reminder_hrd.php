<?php
if (!er()) {
    return;
}
$outstanding = one(
    ("SELECT COUNT(*) total FROM permohonan_pemanggilan WHERE "
        . "status_permohonan='Disetujui' AND pengiriman_dikonfirmasi_at IS NOT NULL "
        . "AND ho_diterima_at IS NULL"),
);
if ($outstanding['total']):
?>
<p class="notice"><?= h($outstanding['total']) ?> berkas belum diterima HO.</p><?php
endif;
$pendingAttendance = one(
    ("SELECT COUNT(*) total,COALESCE(SUM(DATE(waktu_pemanggilan)<?),0) terlambat "
        . "FROM permohonan_pemanggilan WHERE status_permohonan='Disetujui' "
        . "AND hasil_kehadiran IS NULL AND waktu_pemanggilan<=?"),
    [date('Y-m-d'), date('Y-m-d H:i:s')],
);
if ($pendingAttendance['total']):
?>
<p class="notice"><?= h($pendingAttendance['total']) ?> panggilan belum dikonfirmasi;
    <?= h($pendingAttendance['terlambat']) ?> sudah melewati hari H. Pastikan hasil dengan cabang
    agar tindak lanjut panggilan kedua tidak tertunda.</p><?php
endif;
