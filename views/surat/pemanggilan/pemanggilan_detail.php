<?php
if (!er() && (empty($panggilanReadOnly) || !panggilanAccess($detailRecord))) {
    http_response_code(403);
    return;
}
$r = $detailRecord;
$readOnly = !empty($panggilanReadOnly);
$verified = !empty($r['no_surat']);
$canVerify = er() && !$readOnly && $r['status_permohonan'] === 'Diajukan';
$back = $_GET;
unset($back['detail']);
$back['page'] = $readOnly ? 'laporan_pemanggilan' : 'pemanggilan';
$employeeInfo = one('SELECT * FROM karyawan WHERE nik_ktp=?', [$r['nik_ktp']]) ?? [];
$fields = [
    'Nomor Surat' => $r['no_surat'] ?: 'Belum bernomor',
    'Nama Karyawan' => $r['nama'],
    'NIK' => $r['nik'],
    'Jabatan' => $r['jabatan'],
    'Cabang' => $r['nama_cabang'],
    'Alamat' => $r['alamat_surat'] ?: $employeeInfo['alamat'] ?? '-',
    'Tanggal Kirim Surat' => panggilanFormatTanggal($r['tanggal_kirim']),
    'Tanggal Panggilan' => panggilanFormatTanggal($r['waktu_pemanggilan']),
    'Periode Ketidakhadiran' =>
        panggilanFormatTanggal($r['tanggal_mangkir_mulai']) .
        ' s.d. ' .
        panggilanFormatTanggal($r['tanggal_mangkir_selesai']),
];
$signerFields = [
    'Penandatangan' => $r['nama_penandatangan'],
    'Jabatan Penandatangan' => $r['jabatan_penandatangan'],
    'Tembusan' => 'HRD/ Dept. ERIR',
];
$files = all('SELECT * FROM lampiran_pemanggilan WHERE id_permohonan=? ORDER BY id_lampiran', [
    $r['id_permohonan'],
]);
$supportFiles = array_filter($files, fn($file) => $file['jenis'] === 'Pendukung');
$deliveryLabels = ['Bukti kirim pos' => 'Bukti Kirim', 'Scan surat bertanda tangan' => 'Surat TTD'];
$deliveryFiles = panggilanDeliveryFiles($r, $files);
$processFiles = array_filter(
    $files,
    fn($file) => $file['jenis'] !== 'Pendukung' && !isset($deliveryLabels[$file['jenis']]),
);
$d = panggilanDeadlines($r);
$preview =
    '?' .
    http_build_query(
        array_merge($_GET, [
            'page' => 'pemanggilan_print',
            'id' => (int) $r['id_permohonan'],
            'from_report' => $readOnly ? '1' : '0',
            'draft' => $verified ? '0' : '1',
            'arsip' => ($r['status_surat'] ?? '') === 'Dibatalkan' ? '1' : '0',
        ]),
    );
?>
<link
    rel="stylesheet"
    href="assets/pemanggilan-verification.css?v=<?=
        filemtime(__DIR__ . '/../../../assets/pemanggilan-verification.css')
    ?>"
>
<section class="panel panggilan-verification-panel">
    <header class="panggilan-verification-header">
        <div>
            <h3><?= $canVerify ? 'Verifikasi Permohonan' : ($readOnly ? 'Detail Laporan' : 'Detail') ?>
                Pemanggilan</h3>
            <div class="panggilan-verification-status">
                <small>PG-<?= (int) $r['id_permohonan'] ?></small><?= panggilanStatusPill($r) ?>
            </div>
        </div>
        <div class="panggilan-verification-meta"><small>Diajukan
                <?= h(panggilanFormatTanggal($r['created_at'], true)) ?> WIB</small><a
                class="btn small"
                href="?<?= h(http_build_query($back)) ?>"
            >Kembali<?= $readOnly ? ' ke Laporan' : '' ?></a></div>
    </header>
    <div class="panggilan-verification-grid">
        <dl class="panggilan-verification-fields"><?php
        foreach ($fields as $label => $value):
        ?>
            <div>
                <dt><?= h($label) ?></dt>
                <dd><?= nl2br(h($value ?: '-')) ?></dd>
            </div><?php
            endforeach;
            ?>
        </dl>
        <div class="panggilan-verification-support">
            <section class="panggilan-evidence">
                <h4>Bukti Pendukung</h4>
                <?php
                if ($supportFiles):
                ?>
                <div class="panggilan-evidence-buttons"><?php
                foreach ($supportFiles as $file):
                ?>
                    <a
                        class="btn small"
                        href="?page=pemanggilan_file&amp;id=<?= (int) $file['id_lampiran'] ?>"
                        target="_blank"
                        rel="noopener"
                        title="<?= h($file['nama_file_asli']) ?>"
                        aria-label="Lihat <?= h($file['nama_file_asli']) ?>"
                    >Lihat</a><?php
                    endforeach;
                    ?>
                </div><?php
                else:
                ?>
                <p class="muted">Belum ada bukti pendukung.</p><?php
                endif;
                ?>
            </section>
            <dl class="panggilan-verification-fields"><?php
            foreach ($signerFields as $label => $value):
            ?>
                <div>
                    <dt><?= h($label) ?></dt>
                    <dd><?= h($value ?: '-') ?></dd>
                </div><?php
                endforeach;
                ?>
            </dl>
            <?php
            if (trim($r['alasan_pemanggilan'] ?? '') !== ''):
            ?>
            <section class="panggilan-request-description">
                <h4>Keterangan Pemohon</h4>
                <p><?= nl2br(h($r['alasan_pemanggilan'])) ?></p>
            </section><?php
            endif;
            ?>
        </div>
    </div>
    <div class="panggilan-verification-actions">
        <?php
        if (er()):
        ?>
        <a
            class="btn"
            href="<?= h($preview) ?>"
            target="_blank"
            rel="noopener"
        >Pratinjau Surat</a><?php
        endif;
        ?>
        <?php
        if ($canVerify):
        ?>
        <form
            method="post"
            onsubmit="return confirm('Verifikasi berkas permohonan dan terbitkan nomor surat?');"
        ><input
                type="hidden"
                name="csrf"
                value="<?= csrf() ?>"
            ><input
                type="hidden"
                name="id_permohonan"
                value="<?= (int) $r['id_permohonan'] ?>"
            ><button
                class="primary"
                name="action"
                value="panggilan_approve"
            >Verifikasi Berkas</button></form><?php
            endif;
            ?>
        <?php
        if (
            !$readOnly &&
            $r['status_permohonan'] === 'Disetujui' &&
            panggilanDelivered($r) &&
            empty($r['ho_diterima_at'])
        ):
        ?>
        <form
            method="post"
            onsubmit="return confirm('Berkas fisik pemanggilan sudah diterima ER/IR?');"
        ><input
                type="hidden"
                name="csrf"
                value="<?= csrf() ?>"
            ><input
                type="hidden"
                name="id_permohonan"
                value="<?= (int) $r['id_permohonan'] ?>"
            ><button
                class="primary"
                name="action"
                value="panggilan_ho"
            >Konfirmasi Berkas Diterima</button></form><?php
            endif;
            ?>
        <?php
        if (er() && panggilanThirdAvailable($r)):
        ?>
        <a
            class="btn"
            href="?page=pemanggilan&amp;lanjut=<?= (int) $r['id_permohonan'] ?>"
        >Surat Ketiga (Opsional)</a><?php
        endif;
        ?>
    </div>
    <p class="panggilan-verification-note"><em>Konfirmasi tersedia tanpa batas buka/tutup tanggal.
            Reminder tetap pada hari panggilan pukul 12.00 WIB. Tenggat kirim
            salinan bertanda tangan dan bukti kirim ke HO:
            <?= h(panggilanFormatTanggal($d['tenggat'])) ?> (H+3 hari kalender dari tanggal kirim
            yang tercantum).</em></p>
</section>
<?php
if ($verified):
?>
<section class="panel panggilan-process-panel">
    <h3>Kronologi dan Berkas</h3>
    <div class="summary">
        <div><b>Konfirmasi Cetak:</b> <?=
        h(
                $r['cetak_dikonfirmasi_at']
                    ? panggilanFormatTanggal($r['cetak_dikonfirmasi_at'], true)
                    : 'Belum dicatat',
            )
        ?></div>
        <div class="delivery-files"><b>Berkas Unggahan:</b>
            <?php
            if (!$deliveryFiles):
            ?>
            <span class="muted">Belum diunggah</span><?php
            else:
            ?>
            <div class="delivery-file-buttons"><?php
            foreach ($deliveryLabels as $kind => $label):
                if (isset($deliveryFiles[$kind])):
                    $file = $deliveryFiles[$kind];
            ?>
                <a
                    class="btn small"
                    href="?page=pemanggilan_file&amp;id=<?= (int) $file['id_lampiran'] ?>"
                    target="_blank"
                    rel="noopener"
                    title="<?= h($file['nama_file_asli']) ?>"
                    aria-label="Buka <?= h($label) ?>"
                ><?= h($label) ?></a><?php
                else:
                ?>
                <span class="muted"><?= h($label) ?>: Belum diunggah</span><?php
                    endif;
                endforeach;
                ?>
            </div>
            <?php
            if (count($deliveryFiles) === 2 && $r['pengiriman_dikonfirmasi_at']):
            ?>
            <small class="delivery-file-time">Diunggah
                <?= h(panggilanFormatTanggal($r['pengiriman_dikonfirmasi_at'], true)) ?> WIB</small><?php
                    endif;
                endif;
                ?>
        </div>
        <?php
        foreach (
            [
                'Berkas Fisik Diterima ER/IR' => $r['ho_diterima_at'],
                'Waktu Hadir Aktual' => $r['waktu_hadir'],
            ]
            as $label => $value
        ):
        ?>
        <div><b><?= h($label) ?>:</b>
            <?= h($value ? panggilanFormatTanggal($value, true) : 'Belum dicatat') ?></div><?php
            endforeach;
            ?>
        <div><b>Hasil Kehadiran:</b> <?= h($r['hasil_kehadiran'] ?: 'Belum dikonfirmasi') ?></div>
    </div>
    <?php
    foreach ($processFiles as $file):
    ?>
    <p><a
            class="btn small"
            href="?page=pemanggilan_file&amp;id=<?= (int) $file['id_lampiran'] ?>"
            target="_blank"
            rel="noopener"
        ><?= h($file['jenis'] . ': ' . $file['nama_file_asli']) ?></a></p><?php
        endforeach;
        ?>
    <?php
    if ($r['catatan_validasi']):
    ?>
    <div class="notice"><b>Catatan ER/IR</b>
        <p><?= nl2br(h($r['catatan_validasi'])) ?></p>
    </div><?php
    endif;
    ?>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Aktivitas</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody><?php
            foreach (
                all('SELECT * FROM aktivitas_pemanggilan WHERE id_permohonan=? ORDER BY id', [
                    $r['id_permohonan'],
                ])
                as $event
            ):
                $eventText = $event['detail'];
                if (str_starts_with($event['jenis'], 'REMINDER_')) {
                    $eventText = panggilanReminderLogText(substr($event['jenis'], 9)) ?? $eventText;
                }
                if ($event['jenis'] === 'KEHADIRAN') {
                    $attendance = json_decode($eventText, true);
                    if (is_array($attendance)) {
                        $eventText =
                            'Hasil: ' .
                            ($attendance['hasil'] ?? '-') .
                            (!empty($attendance['waktu_hadir'])
                                ? ' | Waktu hadir: ' .
                                    panggilanFormatTanggal($attendance['waktu_hadir'], true)
                                : '') .
                            (!empty($attendance['terlambat']) ? ' | Input susulan setelah hari H' : '') .
                            (!empty($attendance['catatan']) ? ' | Catatan: ' . $attendance['catatan'] : '');
                    }
                }
                $eventLabel = match ($event['jenis']) {
                    'DIKEMBALIKAN' => 'Catatan perbaikan',
                    'PERBAIKAN_DIKIRIM' => 'Perbaikan dikirim ulang',
                    'KEHADIRAN' => 'Konfirmasi kehadiran',
                    'HO_DITERIMA' => 'Berkas diterima ER/IR',
                    'PENERBITAN' => 'Verifikasi dan penerbitan nomor',
                    'KONFIRMASI_CETAK_KIRIM' => 'Cetak dan kirim pos',
                    'REMINDER_BUKTI_KIRIM' => 'Pengingat bukti kirim',
                    'REMINDER_HARI_PANGGILAN', 'REMINDER_KONFIRMASI_SIANG' => 'Pengingat konfirmasi kehadiran',
                    'REMINDER_KONFIRMASI_SORE' => 'Pengingat ulang kehadiran',
                    'REMINDER_ESKALASI_KEHADIRAN_H1' => 'Eskalasi kehadiran (H+1)',
                    'REMINDER_KONFIRMASI_TERLAMBAT' => 'Batas konfirmasi terlewati',
                    'REMINDER_PANGGILAN_KEDUA_H1' => 'Pengingat panggilan kedua',
                    'REMINDER_HARDCOPY_HO' => 'Pengingat berkas HO',
                    default => ucfirst(strtolower(str_replace('_', ' ', $event['jenis']))),
                };
            ?>
                <tr>
                    <td><?= h(panggilanFormatTanggal($event['created_at'], true)) ?></td>
                    <td><?= h($eventLabel) ?></td>
                    <td><?= nl2br(h($eventText)) ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section>
<?php
endif;
