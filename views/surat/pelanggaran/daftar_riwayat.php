<?php
if ($record) {
    require __DIR__ . '/laporan_detail.php';
    return;
}
$showActions = me()['role'] !== 'PIMPINAN';
$violationArticles = [];
$violationReasons = [];
$letterIds = array_values(array_unique(array_filter(array_column($rows, 'id_surat'))));
if ($letterIds) {
    $placeholders = implode(',', array_fill(0, count($letterIds), '?'));
    foreach (
        all(
            "SELECT x.id_surat,p.nomor_pasal,p.tentang_pasal,a.poin_ayat,a.isi_ayat FROM "
                . "surat_dasar_pasal x JOIN ayat_pasal a ON a.id_ayat=x.id_ayat JOIN "
                . "pasal_peraturan p ON p.id_pasal=a.id_pasal WHERE x.id_surat IN "
                . "($placeholders) ORDER BY x.id_surat,x.no_urut",
            $letterIds,
        )
        as $article
    ) {
        $violationArticles[$article['id_surat']][] = $article;
    }
    foreach (
        all(
            "SELECT id_surat,isi_pelanggaran FROM detail_pelanggaran WHERE "
                . "id_surat IN ($placeholders) ORDER BY id_surat,urutan_poin",
            $letterIds,
        )
        as $reason
    ) {
        $violationReasons[$reason['id_surat']][] = $reason['isi_pelanggaran'];
    }
}
$branchReportModule = 'peringatan';
require __DIR__ . '/../../../includes/branch_report_filters.php';
$reportColumns = [
    'kode_tiket' => 'Tiket',
    'nik' => 'NIK',
    'nama' => 'Nama',
    'nama_cabang' => 'Cabang',
    'nama_dept' => 'Departemen',
    'jabatan' => 'Jabatan',
    'jenis_surat' => 'Jenis Surat',
    'points' => 'Pelanggaran',
    'periode' => 'Masa Berlaku',
    'status_tiket' => 'Status Permohonan',
    'status_surat' => 'Status Surat',
];
$defaultColumns = array_keys($reportColumns);
$reportToolbarTabs = true;
$requestListPage = 'riwayat';
?>
<form
    id="recapForm"
    method="post"
    action="?<?= h(http_build_query(array_merge($_GET, ['page' => 'riwayat_export']))) ?>"
    target="_blank"
><input
        type="hidden"
        name="csrf"
        value="<?= csrf() ?>"
    ><?php
    require __DIR__ . '/../../../includes/report_recap_picker.php';
    ?>
</form>
<p class="muted">Pilih baris dan kolom rekap. Excel memuat seluruh kolom untuk baris terpilih.</p>
<section class="panel table-panel">
    <h3>Hasil (<?= count($rows) ?> data)</h3>
    <div class="scroll">
        <table
            data-recap-table
            data-recap-fixed-cols="<?= $showActions ? 2 : 1 ?>"
        >
            <thead>
                <tr>
                    <th><input
                            type="checkbox"
                            id="allRows"
                            form="recapForm"
                            checked
                            aria-label="Pilih semua baris"
                        ></th>
                    <th data-recap-key="kode_tiket">Tiket</th>
                    <th data-recap-key="nik">NIK</th>
                    <th data-recap-key="nama">Nama</th>
                    <th data-recap-key="nama_cabang">Cabang</th>
                    <th data-recap-key="nama_dept">Dept</th>
                    <th data-recap-key="jabatan">Jab</th>
                    <th data-recap-key="jenis_surat">ST/SP</th>
                    <th data-recap-key="points">Pelanggaran</th>
                    <th data-recap-key="periode">Masa Berlaku</th>
                    <th data-recap-key="status_tiket">Status Permohonan</th>
                    <th data-recap-key="status_surat">Status Surat</th><?php
                    if ($showActions):
                    ?>
                    <th>Aksi</th><?php
                    endif;
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($rows as $r):
                    $detailUrl =
                        '?' . http_build_query(array_merge($_GET, ['page' => 'riwayat', 'id' => $r['id_tiket']]));
                ?>
                <tr>
                    <td><input
                            type="checkbox"
                            name="selected[]"
                            form="recapForm"
                            value="<?= (int) $r['id_tiket'] ?>"
                            checked
                            aria-label="Pilih <?= h($r['kode_tiket']) ?>"
                        ></td>
                    <td data-recap-key="kode_tiket"><?= h($r['kode_tiket']) ?></td>
                    <td data-recap-key="nik"><?= h($r['nik']) ?></td>
                    <td data-recap-key="nama"><?= h($r['nama']) ?></td>
                    <td data-recap-key="nama_cabang"><?= h($r['nama_cabang']) ?></td>
                    <td data-recap-key="nama_dept"><?= h($r['nama_dept'] ?: '-') ?></td>
                    <td data-recap-key="jabatan"><?= h($r['jabatan'] ?: '-') ?></td>
                    <td data-recap-key="jenis_surat"><?= h($r['jenis_surat'] ?: '-') ?></td>
                    <td
                        class="violation-cell"
                        data-recap-key="points"
                    ><b>Pasal yang dilanggar</b><?php
                    if (!empty($violationArticles[$r['id_surat']])):
                        foreach ($violationArticles[$r['id_surat']] as $article):
                    ?>
                        <p><?php
                        echo h('Pasal ' . $article['nomor_pasal'] . ' ayat ' . $article['poin_ayat']);
                        if (!empty($article['tentang_pasal'])):
                        ?>
                            - <?=
                            h($article['tentang_pasal']);
                                        endif
                            ?><br><?= nl2br(h($article['isi_ayat'])) ?></p><?php
                endforeach;
            else:
            ?>
                        <p>-</p><?php
                        endif;
                        ?>
                        <b>Alasan pelanggaran</b><?php
                        if (!empty($violationReasons[$r['id_surat']])):
                        ?>
                        <ol><?php
                        foreach ($violationReasons[$r['id_surat']] as $reason):
                        ?>
                            <li><?= nl2br(h($reason)) ?></li><?php
                            endforeach;
                            ?>
                        </ol><?php
                        else:
                        ?>
                        <p><?= nl2br(h($r['ket_pemohon'] ?: '-')) ?></p><?php
                        endif;
                        ?>
                    </td>
                    <td data-recap-key="periode"><?= h($r['tgl_mulai'] ?: '-') ?> s.d.
                        <?= h($r['tgl_selesai'] ?: '-') ?></td>
                    <td data-recap-key="status_tiket">
                        <?= statusBadge($r['status_tiket'], $r['tgl_terima'] ?? null) ?></td>
                    <td data-recap-key="status_surat"><?= letterValidityBadge($r) ?></td>
                    <?php
                    if ($showActions):
                    ?>
                    <td>
                        <p><a
                                class="btn small"
                                href="<?= h($detailUrl) ?>"
                            >Lihat Detail</a></p>
                        <?php
                        if (branchActionsLocked($r) || letterExpired($r)):
                        ?>
                        <button
                            class="small"
                            disabled
                            title="<?=
                            h(
                                            letterExpired($r)
                                                ? 'Masa berlaku surat telah berakhir.'
                                                : (!empty($r['cetak_dikonfirmasi'])
                                                    ? 'Cetak sudah dikonfirmasi.'
                                                    : 'Surat sudah diterima ER/IR.'),
                                        )
                            ?>"
                        ><?= !empty($r['jumlah_revisi']) ? 'Cetak Ulang' : 'Cetak SP' ?></button>
                        <?php
                        elseif (branchPrintAvailable($r) && $r['id_surat']):
                        ?>
                        <form
                            method="post"
                            target="_blank"
                        ><input
                                type="hidden"
                                name="csrf"
                                value="<?= csrf() ?>"
                            ><input
                                type="hidden"
                                name="action"
                                value="mark_print"
                            ><input
                                type="hidden"
                                name="id_tiket"
                                value="<?= $r['id_tiket'] ?>"
                            ><button
                                class="small"><?= !empty($r['jumlah_revisi']) ? 'Cetak Ulang' : 'Cetak SP' ?></button>
                        </form>
                        <?php
                        if (!$r['cetak_dikonfirmasi']):
                        ?>
                        <form
                            method="post"
                            onsubmit="return confirm(
            'KONFIRMASI HASIL CETAK SURAT\n\nPastikan surat telah berhasil '
            +             'dicetak secara lengkap, terbaca dengan jelas, serta identitas '
            +             'karyawan dan seluruh isinya telah diperiksa dan dinyatakan '
            +             'benar.\n\nDengan memilih OK, Anda menyatakan hasil cetak telah valid '
            +             'dan siap digunakan. Setelah konfirmasi, akses cetak surat ini akan '
            +             'dikunci dan Anda tidak dapat mencetak ulang melalui sistem.\n\nJika '
            +             'Anda belum yakin atas kebenaran isi atau hasil cetak, pilih Batal. '
            +             'Jangan melakukan konfirmasi sebelum pemeriksaan selesai.\n\nApakah '
            +             'Anda yakin akan mengonfirmasi hasil cetak ini?'
        )"
                        ><input
                                type="hidden"
                                name="csrf"
                                value="<?= csrf() ?>"
                            ><input
                                type="hidden"
                                name="action"
                                value="confirm_print"
                            ><input
                                type="hidden"
                                name="id_tiket"
                                value="<?= (int) $r['id_tiket'] ?>"
                            ><button
                                class="small"
                                <?= $r['cetak_dibuka'] ? '' : 'disabled' ?>
                            >Konfirmasi Sudah Dicetak</button></form><?php
                                endif;
                            else:
                            ?>
                        Belum tersedia<?php
                        endif;
                        if ($r['cetak_dikonfirmasi']):
                        ?>
                        <p><small>Dikonfirmasi dicetak: <?= h($r['cetak_dikonfirmasi']) ?><br>Oleh:
                                <?= h($r['cetak_oleh']) ?></small></p><?php
                                endif;
                                ?>
                    </td><?php
                    endif;
                    ?>
                </tr>
                <?php
                endforeach;
                if (!$rows):
                ?>
                <tr>
                    <td
                        data-recap-empty
                        colspan="<?= count($defaultColumns) + ($showActions ? 2 : 1) ?>"
                    >Tidak ada riwayat pembinaan pada tab dan filter ini.</td>
                </tr><?php
                endif;
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php
require __DIR__ . '/../../../includes/report_pagination.php';
?>
<script>
    // Muat ulang setelah kembali dari tab cetak agar tombol konfirmasi tersedia.
    document.querySelectorAll('form[target="_blank"]').forEach(form => {
        if (!form.querySelector('[name="action"][value="mark_print"]')) return;
        form.addEventListener('submit', () => {
            window.addEventListener('focus', () => location.reload(), {
                once: true
            });
        });
    });
</script>

<script
    src="assets/recap.js?v=<?= filemtime(__DIR__ . '/../../../assets/recap.js') ?>"
    defer
></script>
