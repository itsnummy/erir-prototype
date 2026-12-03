<?php
if (!er()) {
    http_response_code(403);
    return;
}
if (isset($detailRecord)) {
    $panggilanReadOnly = true;
    require __DIR__ . '/pemanggilan_detail.php';
    return;
}
$reportModule = 'pemanggilan';
require __DIR__ . '/../../../includes/report_filters.php';
if (($_GET['tampilkan'] ?? '') !== '1') {
    return;
}
$reportRows = panggilanReportRows();
$reportColumns = panggilanReportColumns();
unset($reportColumns['hasil_kehadiran']);
$defaultColumns = [
    'kode_tiket',
    'no_surat',
    'nik',
    'nama',
    'nama_cabang',
    'jenis_pemanggilan',
    'waktu_pemanggilan',
    'status_proses',
];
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
    >
    <?php
    require __DIR__ . '/../../../includes/report_recap_picker.php';
    ?>
    <p class="muted">Pilih baris dan kolom rekap. Excel memuat seluruh kolom untuk baris terpilih.
        Laporan hanya untuk melihat data.</p>
    <section class="panel table-panel">
        <h3>Hasil (<?= count($reportRows) ?> data)</h3>
        <div class="scroll">
            <table
                id="result"
                class="panggilan-report-table"
                data-recap-table
            >
                <thead>
                    <tr>
                        <th><input
                                type="checkbox"
                                id="allRows"
                                checked
                                aria-label="Pilih semua baris"
                            ></th><?php
                            foreach ($reportColumns as $key => $label):
                            ?>
                        <th
                            data-recap-key="<?= h($key) ?>"
                            <?= in_array($key, $defaultColumns, true) ? '' : 'hidden' ?>
                        ><?= h($label) ?></th><?php
                        endforeach;
                        ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($reportRows as $r):
                        $display = panggilanReportExportRows([$r])[0];
                    ?>
                    <tr>
                        <td><input
                                type="checkbox"
                                name="selected[]"
                                value="<?= (int) $r['id_permohonan'] ?>"
                                checked
                                aria-label="Pilih <?= h($r['kode_tiket']) ?>"
                            ></td><?php
                            foreach ($reportColumns as $key => $label):
                            ?>
                        <td
                            data-recap-key="<?= h($key) ?>"
                            <?= in_array($key, $defaultColumns, true) ? '' : 'hidden' ?>
                        ><?php
                        if ($key === 'status_proses'):
                            echo panggilanStatusPill($r);
                            if ($r['status_permohonan'] === 'Ditolak'):
                        ?>
                            <small>Perlu perbaikan</small><?php
                                endif;
                            elseif ($key === 'jenis_pemanggilan'):
                            ?>
                            P<?=
                            (int) $r['tingkat'];
                                    else:
                                        echo nl2br(h($display[$key] ?? '-'));
                                    endif
                            ?>
                        </td><?php
                        endforeach;
                        ?>
                        <td><a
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
                            >Lihat Detail</a></td>
                    </tr><?php
                    endforeach;
                    if (!$reportRows):
                    ?>
                    <tr>
                        <td
                            data-recap-empty
                            colspan="<?= count($defaultColumns) + 2 ?>"
                        >Tidak ada surat sesuai filter.</td>
                    </tr><?php
                    endif;
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</form>
<script
    src="assets/recap.js"
    defer
></script>
