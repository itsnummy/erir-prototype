<?php

function panggilanReminderLogText(string $kind): ?string
{
    return match ($kind) {
        'BUKTI_KIRIM' => 'Pengingat kepada cabang untuk mengunggah scan surat bertanda tangan dan bukti kirim pos.',
        'HARI_PANGGILAN', 'KONFIRMASI_SIANG' => 'Pengingat kepada cabang untuk mengonfirmasi kehadiran pada hari panggilan.',
        'KONFIRMASI_SORE' => 'Pengingat ulang kepada cabang dan ER/IR karena hasil kehadiran belum dikonfirmasi.',
        'ESKALASI_KEHADIRAN_H1' => 'Eskalasi kepada cabang dan ER/IR karena hasil kehadiran belum dikonfirmasi sampai H+1.',
        'KONFIRMASI_TERLAMBAT' => 'Konfirmasi belum diisi setelah H+3. Cabang dan ER/IR diminta menindaklanjuti; konfirmasi tetap tersedia.',
        'PANGGILAN_KEDUA_H1' => 'Pengingat kepada cabang dan ER/IR untuk membuat dan mengirim panggilan kedua setelah hasil Tidak Hadir dikonfirmasi.',
        'HARDCOPY_HO' => 'Pengingat kepada cabang dan ER/IR mengenai tenggat pengiriman salinan surat bertanda tangan dan bukti kirim ke HO.',
        default => null,
    };
}

function panggilanReminderPlan(array $r, DateTimeImmutable $now): array
{
    $today = $now->format('Y-m-d');
    $schedule = substr($r['waktu_pemanggilan'], 0, 10);
    $window = panggilanAttendanceWindow($r);
    $nextMorning = (new DateTimeImmutable($schedule))->modify('+1 day')->setTime(8, 0);
    $messages = [];
    $identity = $r['nama'] . ' / NIK ' . $r['nik'] . ' / ' . $r['nama_cabang'] .
        ' / Jadwal ' . $schedule . ".\n";
    $confirmationLink = 'index.php?page=laporan_pemanggilan&tab=semua#konfirmasi-' . $r['id_permohonan'];
    $detailLink = 'index.php?page=laporan_pemanggilan&detail=' . $r['id_permohonan'] . '&tampilkan=1';
    $pending = empty($r['hasil_kehadiran']);
    $confirmation = 'Pastikan hasil kehadiran pada hari panggilan. Jangan menetapkan Tidak Hadir '
        . 'sebelum batas waktu hadir terlewati. Konfirmasi tersedia tanpa batas buka/tutup tanggal; '
        . 'target pengisian tetap pada hari H. '
        . (panggilanDelivered($r) ? '' : 'Lengkapi scan bertanda tangan dan bukti kirim agar konfirmasi dapat disimpan. ')
        . "\n" . $confirmationLink;
    if (!panggilanDelivered($r) && $today >= ($r['tanggal_kirim'] ?: $r['tanggal_surat'])) {
        $messages['BUKTI_KIRIM'] = [
            'roles' => ['CABANG'],
            'subject' => 'Lengkapi bukti pengiriman',
            'body' => $identity . "Unggah scan surat bertanda tangan dan bukti kirim.\n" . $detailLink,
        ];
    }
    if ($pending && $today === $schedule && $now->format('H:i') >= '12:00') {
        $afternoon = $now->format('H:i') >= '16:00';
        $messages[$afternoon ? 'KONFIRMASI_SORE' : 'KONFIRMASI_SIANG'] = [
            'roles' => $afternoon ? ['CABANG', 'ERIR'] : ['CABANG'],
            'subject' => $afternoon ? 'Konfirmasi kehadiran belum diisi menjelang akhir kerja' : 'Pastikan hasil kehadiran hari ini',
            'body' => $identity . $confirmation,
        ];
    }
    if ($pending && $now >= $nextMorning && $now <= new DateTimeImmutable($window['closes'])) {
        $messages['ESKALASI_KEHADIRAN_H1'] = [
            'roles' => ['CABANG', 'ERIR'],
            'subject' => 'H+1: segera pastikan kehadiran dan tindak lanjut panggilan',
            'body' => $identity . 'Konfirmasi belum diisi. ER/IR perlu menghubungi cabang untuk memastikan '
                . 'kondisi sebenarnya agar panggilan kedua tidak tertunda. Belum dikonfirmasi tidak berarti '
                . "Tidak Hadir.\n" . $confirmation,
        ];
    }
    if ($pending && $now > new DateTimeImmutable($window['closes'])) {
        $messages['KONFIRMASI_TERLAMBAT'] = [
            'roles' => ['CABANG', 'ERIR'],
            'subject' => 'H+3: konfirmasi kehadiran belum diisi',
            'body' => $identity . 'Konfirmasi belum diisi setelah H+3. Konfirmasi tetap tersedia. '
                . "ER/IR perlu menindaklanjuti dengan cabang; hasil tidak diubah otomatis menjadi Tidak Hadir.\n"
                . $confirmationLink,
        ];
    }
    if ((int) $r['tingkat'] === 1 && ($r['hasil_kehadiran'] ?? '') === 'Tidak Hadir'
        && panggilanDelivered($r) && empty($r['id_permohonan_lanjutan']) && $now >= $nextMorning) {
        $messages['PANGGILAN_KEDUA_H1'] = [
            'roles' => ['CABANG', 'ERIR'],
            'subject' => 'Target H+1: buat dan kirim panggilan kedua',
            'body' => $identity . 'Hasil Tidak Hadir telah dikonfirmasi, tetapi panggilan kedua belum dibuat. '
                . 'Segera pastikan tanggal kirim dan siapkan surat kedua. H+1 adalah target operasional perusahaan.'
                . "\nindex.php?page=pemanggilan&lanjut=" . $r['id_permohonan'],
        ];
    }
    if (empty($r['ho_diterima_at']) && $today >= panggilanDeadlines($r)['tenggat']) {
        $messages['HARDCOPY_HO'] = [
            'roles' => ['CABANG', 'ERIR'],
            'subject' => 'Tenggat pengiriman berkas HO',
            'body' => $identity . 'Tenggat kirim salinan surat bertanda tangan dan bukti kirim ke HO: '
                . panggilanDeadlines($r)['tenggat'] . ' (H+3 hari kalender dari tanggal kirim).' . "\n" . $detailLink,
        ];
    }
    return $messages;
}
function panggilanReminders(?string $now = null): int
{
    $time = new DateTimeImmutable($now ?? 'now');
    $count = 0;
    foreach (all("SELECT p.id_permohonan FROM permohonan_pemanggilan p JOIN surat_pemanggilan s "
        . "USING(id_permohonan) WHERE p.status_permohonan='Disetujui' AND s.status_surat='Terbit'") as $row) {
        db()->beginTransaction();
        try {
            $r = one('SELECT * FROM permohonan_pemanggilan WHERE id_permohonan=? FOR UPDATE', [$row['id_permohonan']]);
            if (!$r || $r['status_permohonan'] !== 'Disetujui') {
                db()->rollBack();
                continue;
            }
            $r['id_permohonan_lanjutan'] = panggilanSuccessor($r)['id_permohonan'] ?? null;
            foreach (panggilanReminderPlan($r, $time) as $kind => $message) {
                if (q('INSERT IGNORE INTO reminder_pemanggilan(id_permohonan,jenis) VALUES(?,?)', [
                    $r['id_permohonan'], $kind,
                ])->rowCount()) {
                    foreach ($message['roles'] as $role) {
                        panggilanNotifyRole($r, $role, $message['subject'], $message['body']);
                    }
                    panggilanEvent(
                        (int) $r['id_permohonan'],
                        'REMINDER_' . $kind,
                        panggilanReminderLogText($kind) ?? $message['subject'],
                    );
                    $count++;
                }
            }
            db()->commit();
        } catch (Throwable $e) {
            if (db()->inTransaction()) {
                db()->rollBack();
            }
            throw $e;
        }
    }
    return $count;
}
