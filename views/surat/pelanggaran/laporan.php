<?php
if ($record && er()) {
    require __DIR__ . '/laporan_detail.php';
    return;
}
$reportModule = 'peringatan';
require __DIR__ . '/../../../includes/report_filters.php';
if (($_GET['tampilkan'] ?? '') !== '1') {
    return;
}
require_once __DIR__ . '/../../../includes/recap.php';
require __DIR__ . '/../../../includes/report_contents.php';
$reportColumns = recapColumns(true);
$defaultColumns = [
    'no_surat',
    'nik',
    'nama',
    'cabang_dept',
    'jabatan',
    'tgl_terima',
    'jenis_surat',
    'periode',
    'status_berlaku',
    'points',
    'pasal',
    'isi_pasal',
    'status_tiket',
];
$validityOptions = warningReportValidityOptions();
$validityFilter = isset($validityOptions[$_GET['status_berlaku'] ?? ''])
    ? $_GET['status_berlaku']
    : '';
?>
<form
    id="warningValidityFilter"
    method="get"
>
    <?php
    foreach ($_GET as $key => $value):
        if (!is_scalar($value) || in_array($key, ['status_berlaku', 'page_no', 'id'], true)) {
            continue;
        }
    ?>
    <input
        type="hidden"
        name="<?= h($key) ?>"
        value="<?= h($value) ?>"
    ><?php
    endforeach;
    ?>
</form>
<form
    id="recapForm"
    method="post"
    action="?<?= h(http_build_query(array_merge($_GET, ['page' => 'export']))) ?>"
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
        <div class="warning-report-heading">
            <h3>Hasil (<?= count($rows) ?> data)</h3>
            <div class="warning-validity-filter"><label for="warning-validity">Status
                    Berlaku</label><select
                    id="warning-validity"
                    name="status_berlaku"
                    form="warningValidityFilter"
                >
                    <option value="">Semua</option><?php
                    foreach ($validityOptions as $value => $label):
                    ?>
                    <option
                        value="<?= h($value) ?>"
                        <?= $validityFilter === $value ? 'selected' : '' ?>
                    ><?= h($label) ?></option><?php
                    endforeach;
                    ?>
                </select><button
                    type="submit"
                    form="warningValidityFilter"
                >Terapkan</button></div>
        </div>
        <div class="scroll">
            <table
                id="result"
                class="warning-report-table"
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
                    foreach ($rows as $r):
                        $validity = warningReportValidity($r);
                    ?>
                    <tr
                        data-validity="<?= h($validity) ?>"
                        <?= $validity === 'berakhir' ? 'class="report-inactive-row"' : '' ?>
                    >
                        <td><input
                                type="checkbox"
                                name="selected[]"
                                value="<?= (int) $r['id_tiket'] ?>"
                                checked
                                aria-label="Pilih <?= h($r['no_surat'] ?: $r['kode_tiket']) ?>"
                            ></td><?php
                            foreach ($reportColumns as $key => $label):
                            ?>
                        <td
                            data-recap-key="<?= h($key) ?>"
                            <?= in_array($key, $defaultColumns, true) ? '' : 'hidden' ?>
                        ><?php
                        if ($key === 'status_tiket'):
                            echo statusBadge($r['status_tiket']);
                        elseif ($key === 'status_berlaku'):
                            echo warningReportValidityBadge($validity);
                        elseif ($key === 'periode'):
                        ?>
                            <time
                                datetime="<?= h($r['tgl_mulai'] ?? '') ?>"><?= h($r['tgl_mulai'] ?: '-') ?></time>
                            <span class="warning-period-separator">s.d.</span> <time
                                datetime="<?= h($r['tgl_selesai'] ?? '') ?>"
                            ><?= h($r['tgl_selesai'] ?: '-') ?></time><?php
                            else:
                                echo nl2br(h(recapValue($r, $key, $reportPoints, $reportArticles)));
                            endif;
                            ?>
                        </td><?php
                        endforeach;
                        ?>
                        <td><a
                                class="btn small report-detail-link"
                                href="?<?=
                                    h(
                                        http_build_query(
                                            array_merge($_GET, [
                                                'page' => 'laporan',
                                                'id' => $r['id_tiket'],
                                            ]),
                                        ),
                                    )
                                ?>"
                            >Lihat Detail</a></td>
                    </tr><?php
                    endforeach;
                    if (!$rows):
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

<?php
require __DIR__ . '/../../../includes/report_pagination.php';
