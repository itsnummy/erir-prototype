<?php
$employeeHistory = all(
    ("SELECT t.*,s.id_surat,s.no_surat,s.status_surat,s.tgl_mulai,"
        . "s.tgl_selesai,j.jenis_surat,
 COALESCE(r.nik,k.nik) nik_histori,"
        . "COALESCE(r.status_nik,'Aktif') status_nik,
 COALESCE(r.nama,"
        . "k.nama) nama_histori,c.nama_cabang,d.nama_dept
 FROM "
        . "transaksi_permohonan t JOIN karyawan k ON k.nik_ktp="
        . "t.nik_terlapor
 LEFT JOIN riwayat_nik_karyawan r ON "
        . "r.id_riwayat_nik=t.id_riwayat_nik
 LEFT JOIN surat_peringatan s "
        . "ON s.id_tiket=t.id_tiket
 LEFT JOIN jenis_surat j ON "
        . "j.id_jenis_surat=s.id_jenis_surat
 JOIN cabang c ON "
        . "c.kode_cabang=COALESCE(r.kode_cabang,k.kode_cabang)
 JOIN "
        . "departemen d ON d.kode_dept=COALESCE(r.kode_dept,k.kode_dept)
 "
        . "WHERE t.nik_terlapor=? AND t.id_tiket<>? AND t.tgl_pengajuan<="
        . "?
 ORDER BY t.tgl_pengajuan DESC,t.id_tiket DESC"),
    [$record['nik_ktp'], $record['id_tiket'], $record['tgl_pengajuan']],
);
$historyPoints = [];
$historyArticles = [];
$historyIds = array_values(array_unique(array_filter(array_column($employeeHistory, 'id_surat'))));
if ($historyIds) {
    $ph = implode(',', array_fill(0, count($historyIds), '?'));
    foreach (
        all(
            "SELECT id_surat,isi_pelanggaran FROM detail_pelanggaran WHERE "
                . "id_surat IN ($ph) ORDER BY id_surat,urutan_poin",
            $historyIds,
        )
        as $point
    ) {
        $historyPoints[$point['id_surat']][] = $point['isi_pelanggaran'];
    }
    foreach (
        all(
            "SELECT x.id_surat,p.nomor_pasal,a.poin_ayat,a.isi_ayat FROM "
                . "surat_dasar_pasal x JOIN ayat_pasal a ON a.id_ayat=x.id_ayat JOIN "
                . "pasal_peraturan p ON p.id_pasal=a.id_pasal WHERE x.id_surat IN ($ph) ORDER BY x.id_surat,x.no_urut",
            $historyIds,
        )
        as $article
    ) {
        $historyArticles[$article['id_surat']][] = $article;
    }
}
?>
<section class="panel table-panel">
    <h3>Histori Pelanggaran Karyawan</h3>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Tiket / Nomor Surat</th>
                    <th>Tanggal Pengajuan</th>
                    <th>NIK saat Pengajuan</th>
                    <th>Nama</th>
                    <th>Cabang / Dept</th>
                    <th>ST/SP</th>
                    <th>Pelanggaran / Dasar Pasal</th>
                    <th>Masa Berlaku</th>
                    <th>Status Surat</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($employeeHistory as $history):
                ?>
                <tr>
                    <td><a
                            href="?page=surat&amp;id=<?= (int) $history['id_tiket'] ?>"><?=
                                h($history['kode_tiket'])
                            ?></a><br><?=
                                h($history['no_surat'] ?: '-')
                            ?>
                    </td>
                    <td><?= h($history['tgl_pengajuan']) ?></td>
                    <td><?= h($history['nik_histori']) ?><br><small><?=
                        h(
                            $history['status_nik'] === 'Aktif' ? 'NIK aktif' : 'NIK tidak aktif',
                        )
                    ?></small>
                    </td>
                    <td><?= h($history['nama_histori']) ?></td>
                    <td><?= h($history['nama_cabang'] . ' / ' . $history['nama_dept']) ?></td>
                    <td><?= h($history['jenis_surat'] ?: '-') ?></td>
                    <td class="violation-cell"><?php
                    foreach ($historyPoints[$history['id_surat']] ?? [$history['ket_pemohon'] ?: '-'] as $point):
                    ?>
                        <p><?= nl2br(h($point)) ?></p><?php
                        endforeach;
                        foreach ($historyArticles[$history['id_surat']] ?? [] as $article):
                        ?>
                        <p><?= h($article['nomor_pasal'] . ' ayat ' . $article['poin_ayat']) ?><br><?=
                            nl2br(h($article['isi_ayat']))
                        ?>
                        </p><?php
                        endforeach;
                        ?>
                    </td>
                    <td><?= h($history['tgl_mulai'] ?: '-') ?> s.d.
                        <?= h($history['tgl_selesai'] ?: '-') ?></td>
                    <td><?php
                    if ($history['status_nik'] !== 'Aktif' && $history['status_surat'] !== 'Dibatalkan'):
                    ?>
                        <span class="pill status-gray">Nonaktif - NIK tidak aktif</span><?php
                        else:
                            echo letterValidityBadge($history);
                        endif;
                        ?>
                    </td>
                </tr>
                <?php
                endforeach;
                if (!$employeeHistory):
                ?>
                <tr>
                    <td
                        colspan="9"
                        class="muted"
                    >Belum ada riwayat pelanggaran sebelumnya.</td>
                </tr><?php
                endif;
                ?>
            </tbody>
        </table>
    </div>
</section>
