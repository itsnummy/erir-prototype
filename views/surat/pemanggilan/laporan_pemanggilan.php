<?php
require_once __DIR__ . '/../../../includes/pemanggilan.php';
if (isset($detailRecord)) {
    $panggilanReadOnly = true;
    require __DIR__ . '/pemanggilan_detail.php';
    return;
}
if (er()) {
    require __DIR__ . '/laporan_erir.php';
    return;
}
try {
    $allReportRows = panggilanReportRows();
} catch (PDOException $e) {
    echo '<p class="notice">Skema pemanggilan belum lengkap.</p>';
    return;
}
$columns = panggilanReportColumns();
$tab = panggilanReportTab();
$reportRows = panggilanReportTabRows($allReportRows);
$tabs = [
    'perlu' => 'Perlu Tindakan',
    'berjalan' => 'Berjalan',
    'selesai' => 'Selesai',
    'semua' => 'Semua',
];
$counts = array_fill_keys(array_keys($tabs), 0);
$confirmRows = [];
foreach ($allReportRows as $r) {
    $counts[$r['_work']['tab']]++;
    $counts['semua']++;
    if (!er() && panggilanCanConfirm($r)) {
        $confirmRows[] = $r;
    }
}
$deliveryRows = array_filter(
    $reportRows,
    fn($r) => $r['status_surat'] === 'Terbit' &&
        !empty($r['cetak_dikonfirmasi_at']) &&
        count($r['_delivery_files']) < 2,
);
$extraKeys = [
    'created_at',
    'tanggal_surat',
    'tgl_terbit',
    'tanggal_reminder',
    'tanggal_tenggat',
    'tanggal_kirim',
    'waktu_hadir',
    'konfirmasi_at',
    'batas_konfirmasi',
    'konfirmasi_terlambat',
    'tempat_pemanggilan',
    'tanggal_mangkir_mulai',
    'tanggal_mangkir_selesai',
    'alasan_pemanggilan',
    'nama_penandatangan',
    'jabatan_penandatangan',
    'catatan_validasi',
    'jabatan',
    'nama_cabang',
];
$reportColumns = array_intersect_key($columns, array_flip($extraKeys));
$defaultColumns = [];
$reportToolbarTabs = true;
$requestListPage = 'laporan_pemanggilan';
$activeRequestTab = $tab;
$requestTabCounts = $counts;
?>
<link
    rel="stylesheet"
    href="assets/pemanggilan-report.css?v=<?= filemtime(__DIR__ . '/../../../assets/pemanggilan-report.css') ?>"
>
<link
    rel="stylesheet"
    href="assets/pemanggilan-list.css?v=<?= filemtime(__DIR__ . '/../../../assets/pemanggilan-list.css') ?>"
>
<div class="panggilan-worklist">

    <?php
    if (er()) {
        require __DIR__ . '/pemanggilan_reminder_hrd.php';
    }
    if ($confirmRows):
        $first = $confirmRows[0];
    ?>
    <section
        class="attendance-banner"
        aria-label="Pengingat konfirmasi kehadiran"
    >
        <p><strong><?= count($confirmRows) ?> surat perlu konfirmasi kehadiran.</strong>
            Konfirmasi tersedia tanpa batas buka/tutup tanggal. Reminder tetap pukul 12.00 WIB
            pada hari panggilan. Setelah hasil Tidak Hadir disimpan, segera buat panggilan
            kedua; targetnya paling lambat H+1 dari jadwal panggilan pertama.</p>
        <?php
        if ($first['tanggal_reminder'] === date('Y-m-d')):
        ?>
        <span class="pill status-red">Target konfirmasi hari ini</span><?php
        elseif ($first['tanggal_reminder'] < date('Y-m-d')):
        ?>
        <span class="pill status-red">Konfirmasi susulan; segera tindak lanjuti</span><?php
        endif;
        ?>
        <button
            type="button"
            class="primary"
            data-confirm="<?= (int) $first['id_permohonan'] ?>"
        >Konfirmasi sekarang</button>
    </section>
    <?php
    endif;
    $branchReportModule = 'pemanggilan';
    require __DIR__ . '/../../../includes/branch_report_filters.php';
    ?>
    <form
        id="recapForm"
        method="post"
        action="?<?= h(http_build_query(array_merge($_GET, ['page' => 'pemanggilan_export']))) ?>"
        target="_blank"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><?php
        require __DIR__ . '/../../../includes/report_recap_picker.php';
        ?>
    </form>
    <p class="muted">Pilih baris dan kolom rekap. Excel memuat seluruh kolom untuk baris terpilih.
    </p>
    <section class="panel worklist-panel">
        <h3 class="worklist-result-heading">Hasil (<?= count($reportRows) ?> data)</h3>
        <div class="scroll">
            <table
                id="result"
                class="worklist-table summons-action-table panggilan-report-table"
                data-recap-table
                data-recap-fixed-cols="10"
                data-recap-fixed-data="1"
                data-recap-expandable="1"
            >
                <colgroup>
                    <col style="width:4%">
                    <col style="width:6%">
                    <col style="width:14%">
                    <col style="width:11%">
                    <col style="width:8%">
                    <col style="width:10%">
                    <col style="width:8%">
                    <col style="width:9%">
                    <col style="width:10%">
                    <col style="width:20%">
                </colgroup>
                <thead>
                    <tr>
                        <th><input
                                type="checkbox"
                                id="allRows"
                                form="recapForm"
                                checked
                                aria-label="Pilih semua baris"
                            ></th>
                        <?php
                        foreach (
                            [
                                'Tiket',
                                'Nomor Surat',
                                'Karyawan',
                                'Tingkat',
                                'Periode Mangkir',
                                'Jadwal Hadir',
                                'Status',
                                'Batas Tindakan',
                            ]
                            as $label
                        ):
                        ?>
                        <th scope="col"><?= h($label) ?></th><?php
                        endforeach;
                        foreach ($extraKeys as $key):
                        ?>
                        <th
                            scope="col"
                            data-extra="<?= h($key) ?>"
                            data-recap-key="<?= h($key) ?>"
                            hidden
                        ><?= h($columns[$key]) ?></th><?php
                        endforeach;
                        ?>
                        <th
                            scope="col"
                            class="worklist-actions"
                        >Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($reportRows as $r):
                        $deadline = panggilanActionDeadline($r);
                        $exportRow = panggilanReportExportRows([$r])[0];
                    ?>
                    <tr class="<?= $r['_work']['tab'] === 'perlu' ? 'needs-action' : '' ?>">
                        <td><input
                                type="checkbox"
                                name="selected[]"
                                form="recapForm"
                                value="<?= (int) $r['id_permohonan'] ?>"
                                checked
                                aria-label="Pilih <?= h($r['kode_tiket']) ?>"
                            ></td>
                        <td><strong><?= h($r['kode_tiket']) ?></strong></td>
                        <td data-recap-key="no_surat"><?= panggilanNumber($r) ?></td>
                        <td><strong><?= h($r['nama']) ?></strong><small><?=
                            h($r['nik'] . ' · ' . $r['jabatan'])
                        ?></small><?php
                        if (!empty($r['catatan_validasi'])):
                        ?>
                            <span
                                class="pill status-amber hrd-note"
                                title="<?= h($r['catatan_validasi']) ?>"
                            >Ada catatan ER/IR</span><?php
                            endif;
                            ?>
                        </td>
                        <td><span class="pill level-badge">P<?= (int) $r['tingkat'] ?></span></td>
                        <td><strong><?=
                        h(
                                panggilanFormatTanggal($r['tanggal_mangkir_mulai']) .
                                    ' – ' .
                                    panggilanFormatTanggal($r['tanggal_mangkir_selesai']),
                            )
                        ?></strong><?php
    if ($r['tanggal_mangkir_mulai'] && $r['tanggal_mangkir_selesai']):
    ?>
                            <small><?=
                            (int) (new DateTimeImmutable($r['tanggal_mangkir_mulai']))->diff(
                                        new DateTimeImmutable($r['tanggal_mangkir_selesai']),
                                    )->days + 1
                            ?> hari berturut-turut</small><?php
        endif;
        ?>
                        </td>
                        <td><strong><?= h(panggilanFormatTanggal($r['waktu_pemanggilan'])) ?></strong>
                        </td>
                        <td><?= panggilanStatusPill($r) ?></td>
                        <td class="<?= h($deadline['class']) ?>">
                            <strong><?= h($deadline['title']) ?></strong><small><?=
                                h($deadline['detail'])
                            ?></small><?php
                            if ($r['_work']['key'] === 'confirm' && $r['tanggal_reminder'] === date('Y-m-d')):
                            ?>
                            <span class="pill status-red">Target hari ini</span><?php
                            endif;
                            ?>
                        </td>
                        <?php
                        foreach ($extraKeys as $key):
                        ?>
                        <td
                            data-extra="<?= h($key) ?>"
                            data-recap-key="<?= h($key) ?>"
                            hidden
                        ><?= nl2br(h($exportRow[$key] ?? '-')) ?></td><?php
                        endforeach;
                        ?>
                        <td class="worklist-actions"><?php
                        if (me()['role'] !== 'PIMPINAN'):
                        ?>
                            <a
                                class="btn small"
                                href="?<?=
                                h(
                                            http_build_query(
                                                array_merge($_GET, [
                                                    'page' => 'laporan_pemanggilan',
                                                    'detail' => $r['id_permohonan'],
                                                ]),
                                            ),
                                        )
                                ?>"
                            >Lihat Detail</a><?php
                            endif;
                            if ($r['status_permohonan'] === 'Ditolak'):
                            ?>
                            <a
                                class="btn"
                                href="?page=pemanggilan&amp;edit=<?= (int) $r['id_permohonan'] ?>"
                            >Perbaiki Permohonan</a><?php
                            endif;
                            if (!er() && panggilanCanConfirm($r)):
                            ?>
                            <button
                                type="button"
                                class="primary"
                                data-confirm="<?= (int) $r['id_permohonan'] ?>"
                            >Konfirmasi Kehadiran</button><?php
                            endif;
                            if (!empty($r['id_surat'])):
                                require __DIR__ . '/pemanggilan_aksi_cabang.php';
                            else:
                            ?>
                            <a
                                class="btn"
                                href="?page=pemanggilan_print&amp;id=<?= (int) $r['id_permohonan'] ?>&amp;draft=1"
                                target="_blank"
                                rel="noopener"
                            >Lihat Draf</a><?php
                            endif;
                            ?>
                        </td>
                    </tr>
                    <?php
                    endforeach;
                    if (!$reportRows):
                    ?>
                    <tr>
                        <td
                            data-recap-empty
                            colspan="10"
                        >Tidak ada pemanggilan pada tab ini. Pilih tab Semua untuk melihat seluruh
                            hasil filter.</td>
                    </tr><?php
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
        <p class="worklist-footnote">Menampilkan <?= count($reportRows) ?> data. Data proses lainnya
            tersedia di Kolom Surat. Ekspor Excel selalu memuat seluruh kolom rekap.</p>
    </section>
    <?php
    foreach ($deliveryRows as $r):
        $deliveryDeadline = panggilanDeadlines($r)['tenggat'];
    ?>
    <dialog
        class="attendance-dialog delivery-dialog"
        id="unggah-<?= (int) $r['id_permohonan'] ?>"
        aria-labelledby="unggah-title-<?= (int) $r['id_permohonan'] ?>"
        aria-describedby="unggah-hint-<?= (int) $r['id_permohonan'] ?>"
    >
        <form
            method="post"
            enctype="multipart/form-data"
            class="attendance-form"
        >
            <input
                type="hidden"
                name="csrf"
                value="<?= csrf() ?>"
            ><input
                type="hidden"
                name="id_permohonan"
                value="<?= (int) $r['id_permohonan'] ?>"
            ><input
                type="hidden"
                name="action"
                value="panggilan_confirm_delivery"
            >
            <header>
                <div>
                    <h3 id="unggah-title-<?= (int) $r['id_permohonan'] ?>">Unggah Scan dan Bukti
                        Kirim</h3>
                    <p><?= h($r['kode_tiket'] . ' · ' . $r['no_surat']) ?></p>
                </div><button
                    type="button"
                    data-close
                    aria-label="Tutup unggah scan dan bukti kirim"
                >&times;</button>
            </header>
            <div class="attendance-body">
                <dl class="attendance-facts">
                    <div>
                        <dt>Karyawan</dt>
                        <dd><strong><?= h($r['nama']) ?></strong> · <?= h($r['nik']) ?></dd>
                    </div>
                    <div>
                        <dt>Tenggat Kirim Berkas HO</dt>
                        <dd><?= h(panggilanFormatTanggal($deliveryDeadline)) ?></dd>
                    </div>
                </dl>
                <label>Scan surat bertanda tangan<?= isset($r['_delivery_files']['Scan surat bertanda tangan']) ? ' (sudah tersedia; opsional)' : '' ?><input
                        type="file"
                        name="scan_ttd"
                        <?= isset($r['_delivery_files']['Scan surat bertanda tangan']) ? '' : 'required' ?>
                        accept=".pdf,.jpg,.jpeg,.png"
                    ></label>
                <label>Bukti kirim pos<?= isset($r['_delivery_files']['Bukti kirim pos']) ? ' (sudah tersedia; opsional)' : '' ?><input
                        type="file"
                        name="bukti_kirim"
                        <?= isset($r['_delivery_files']['Bukti kirim pos']) ? '' : 'required' ?>
                        accept=".pdf,.jpg,.jpeg,.png"
                    ></label>
                <p
                    id="unggah-hint-<?= (int) $r['id_permohonan'] ?>"
                    class="muted"
                >PDF/JPG/PNG, maksimal 3 MB per berkas. Kedua berkas wajib dilampirkan.</p>
                <p class="attendance-banner">Fotokopi surat bertanda tangan sebelum dikirim kepada
                    karyawan. Kirim fotokopi beserta bukti kirim ke HO paling lambat
                    <?= h(panggilanFormatTanggal($deliveryDeadline)) ?> (H+3 hari kalender).</p>
            </div>
            <footer><button
                    type="button"
                    data-close
                >Batal</button><button
                    type="submit"
                    class="primary"
                    data-save
                >Simpan Scan dan Bukti Kirim</button></footer>
        </form>
    </dialog>
    <?php
    endforeach;
    if (!er()):
        foreach ($confirmRows as $r):
    ?>
    <dialog
        class="attendance-dialog"
        id="konfirmasi-<?= (int) $r['id_permohonan'] ?>"
        aria-labelledby="konfirmasi-title-<?= (int) $r['id_permohonan'] ?>"
    >
        <form
            method="post"
            enctype="multipart/form-data"
            class="attendance-form"
        >
            <input
                type="hidden"
                name="csrf"
                value="<?= csrf() ?>"
            ><input
                type="hidden"
                name="id_permohonan"
                value="<?= (int) $r['id_permohonan'] ?>"
            ><input
                type="hidden"
                name="action"
                value="panggilan_attendance"
            ><input
                type="hidden"
                name="from_worklist"
                value="1"
            >
            <header>
                <div>
                    <h3 id="konfirmasi-title-<?= (int) $r['id_permohonan'] ?>">Konfirmasi Kehadiran
                    </h3>
                    <p><?= h($r['kode_tiket'] . ' · ' . $r['no_surat']) ?></p>
                </div><button
                    type="button"
                    data-close
                    aria-label="Tutup konfirmasi kehadiran"
                >×</button>
            </header>
            <div class="attendance-body">
                <dl class="attendance-facts">
                    <div>
                        <dt>Karyawan</dt>
                        <dd><strong><?= h($r['nama']) ?></strong> · <?= h($r['nik']) ?></dd>
                    </div>
                    <div>
                        <dt>Jabatan</dt>
                        <dd><?= h($r['jabatan']) ?></dd>
                    </div>
                    <div>
                        <dt>Tanggal panggilan</dt>
                        <dd><strong><?= h(panggilanFormatTanggal($r['waktu_pemanggilan'])) ?></strong>
                        </dd>
                    </div>
                    <div>
                        <dt>Unit</dt>
                        <dd><?= h($r['tempat_pemanggilan']) ?></dd>
                    </div>
                </dl>
                <fieldset>
                    <legend>Apakah karyawan hadir sesuai jadwal?</legend><label
                        class="attendance-choice"
                    ><input
                            type="radio"
                            name="hasil_kehadiran"
                            value="Hadir"
                            required
                        > Hadir</label><label class="attendance-choice"><input
                            type="radio"
                            name="hasil_kehadiran"
                            value="Tidak Hadir"
                            required
                        > Tidak hadir</label>
                </fieldset>
                <div
                    data-attended
                    hidden
                ><label>Waktu hadir aktual<input
                            type="datetime-local"
                            name="waktu_hadir"
                            min="<?= h(substr($r['waktu_pemanggilan'], 0, 10)) ?>T00:00"
                            max="<?= h(min(date('Y-m-d\TH:i'), substr($r['waktu_pemanggilan'], 0, 10) . 'T23:59')) ?>"
                            disabled
                        ></label><label>Bukti hadir (PDF/JPG/PNG, maksimal 3 MB)<input
                            type="file"
                            name="bukti_hadir"
                            accept=".pdf,.jpg,.jpeg,.png"
                            disabled
                        ></label></div>
                <div
                    class="attendance-banner"
                    data-absent
                    hidden
                ><?php
                if ((int) $r['tingkat'] === 1):
                ?>
                    Setelah hasil disimpan, gunakan tombol Buat Panggilan Kedua. Surat kedua terbit
                    setelah tanggal kirim dikonfirmasi, tanpa verifikasi ulang ER/IR.<?php
                    elseif ((int) $r['tingkat'] === 2):
                    ?>
                    Proses kehadiran selesai. ER/IR dapat membuat surat ketiga melalui histori;
                    tindakan ini opsional.<?php
                    else:
                    ?>
                    Proses kehadiran selesai; hasil disampaikan kepada ER/IR.<?php
                    endif;
                    ?>
                </div>
                <label>Catatan (opsional)<textarea
                        name="catatan_kehadiran"
                        maxlength="2000"
                        rows="3"
                    ></textarea></label>
                <p class="muted">Konfirmasi tersedia tanpa batas buka/tutup tanggal. Reminder tetap
                    pada hari panggilan pukul 12.00 WIB. Waktu hadir aktual tetap sesuai tanggal
                    panggilan; waktu input dicatat terpisah.</p>
            </div>
            <footer><button
                    type="button"
                    data-close
                >Batal</button><button
                    type="submit"
                    class="primary"
                    data-save
                    data-level="<?= (int) $r['tingkat'] + 1 ?>"
                    disabled
                >Simpan Konfirmasi</button></footer>
        </form>
    </dialog>
    <?php
        endforeach;
    endif;
    ?>
</div>
<script
    src="assets/recap.js?v=<?= filemtime(__DIR__ . '/../../../assets/recap.js') ?>"
    defer
></script>
<script
    src="assets/pemanggilan-report.js?v=<?= filemtime(__DIR__ . '/../../../assets/pemanggilan-report.js') ?>"
    defer
></script>
