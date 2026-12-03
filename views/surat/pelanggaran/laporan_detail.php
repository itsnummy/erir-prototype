<?php
if (!er() && ($page !== 'riwayat' || !$record || !canSee($record))) {
    http_response_code(403);
    exit('Akses detail ditolak.');
}
$points = $record['id_surat']
    ? all(('SELECT isi_pelanggaran FROM detail_pelanggaran WHERE id_surat=? '
        . 'ORDER BY urutan_poin'), [
        $record['id_surat'],
    ])
    : [];
$articles = $record['id_surat']
    ? all(
        ('SELECT p.nomor_pasal,p.tentang_pasal,a.poin_ayat,a.isi_ayat,'
            . 'd.nama_peraturan FROM surat_dasar_pasal x JOIN ayat_pasal a ON a.id_ayat='
            . 'x.id_ayat JOIN pasal_peraturan p ON p.id_pasal=a.id_pasal JOIN dok_per d ON '
            . 'd.id_peraturan=p.id_peraturan WHERE x.id_surat=? ORDER BY x.no_urut'),
        [$record['id_surat']],
    )
    : [];
$back = $_GET;
unset($back['id']);
$back['page'] = er() ? 'laporan' : 'riwayat';
$back['tampilkan'] = '1';
?>
<section class="panel">
    <div
        class="inline"
        style="justify-content:space-between"
    >
        <h3>Detail Laporan Surat</h3><a
            class="btn"
            href="?<?= h(http_build_query($back)) ?>"
        >Kembali ke Laporan</a>
    </div>
    <?php
    if ($record['id_surat'] && er()):
    ?>
    <p><a
            class="btn"
            href="?<?= h(http_build_query(array_merge($_GET, ['page' => 'print', 'from_report' => '1']))) ?>"
            target="_blank"
            rel="noopener"
        >Pratinjau Surat</a></p><?php
        endif;
        ?>
    <div class="summary">
        <?php
        foreach (
            [
                'Nomor Surat' => 'no_surat',
                'Nomor Tiket' => 'kode_tiket',
                'Jenis Surat' => 'nama_ket',
                'Nama Karyawan' => 'nama',
                'NIK' => 'nik',
                'Cabang' => 'nama_cabang',
                'Departemen' => 'nama_dept',
                'Jabatan' => 'jabatan',
                'Pemohon' => 'pemohon',
                'Tanggal Terbit' => 'tgl_terbit',
                'Mulai Berlaku' => 'tgl_mulai',
                'Selesai Berlaku' => 'tgl_selesai',
                'Status Surat' => 'status_surat',
                'Tembusan' => 'cc_kepada',
            ]
            as $label => $key
        ):
        ?>
        <div><b><?= h($label) ?>:</b> <?= h($record[$key] ?: '-') ?></div><?php
        endforeach;
        ?>
        <div><b>Status Tiket:</b> <?= statusBadge($record['status_tiket'], $record['tgl_terima']) ?>
        </div>
    </div>
    <div class="request-evidence">
        <div class="subpanel"><b>Keterangan Pemohon</b>
            <p><?= nl2br(h($record['ket_pemohon'])) ?></p><small>Tanggal kejadian:
                <?= h($record['tgl_kejadian']) ?></small>
        </div>
        <div class="subpanel"><b>Dokumen Pendukung Pemohon</b>
            <p><?php
            if ($record['bukti_pendukung']):
            ?>
                <a
                    class="btn"
                    href="file.php?id=<?= (int) $record['id_tiket'] ?>"
                    target="_blank"
                    rel="noopener"
                >Lihat Dokumen Pendukung</a><?php
                else:
                ?>
                Tidak ada dokumen pendukung.<?php
                endif;
                ?>
            </p>
        </div>
    </div>
    <hr style="margin:1.5rem 0">
    <h3>Isi Surat <?= h($record['nama_ket'] ?: 'Belum diterbitkan') ?></h3>
    <div style="
        border: 1px solid #c8d0da;
        border-radius: 6px;
        background: #fff;
        padding: 2rem 2.5rem;
        margin-top: 1rem;
        font-size: 0.97rem;
        line-height: 1.8;
    ">
        <p style="margin-bottom:1.2rem">
            Kepada Yth.<br>
            <b><?= h($record['nama']) ?></b><br>
            NIK: <?= h($record['nik']) ?><br>
            Jabatan: <?= h($record['jabatan']) ?><br>
            Cabang: <?= h($record['nama_cabang']) ?>
        </p>
        <p style="margin-bottom:0.5rem">
            Sehubungan dengan hasil pembinaan dan pemeriksaan, yang bersangkutan terbukti melakukan pelanggaran atas hal berikut:
        </p>
        <?php if ($points): ?>
        <ol style="margin:0.5rem 0 1.2rem 1.5rem; padding:0">
            <?php foreach ($points as $point): ?>
            <li style="margin-bottom:0.4rem"><?= nl2br(h($point['isi_pelanggaran'])) ?></li>
            <?php endforeach; ?>
        </ol>
        <?php else: ?>
        <p style="color:#888; font-style:italic; margin-bottom:1.2rem">Belum ada poin keterangan ER/IR.</p>
        <?php endif; ?>

        <p style="margin-bottom:0.5rem">Dengan mengacu kepada Peraturan Perusahaan:</p>
        <?php if ($articles): ?>
        <ol style="margin:0.5rem 0 1.2rem 1.5rem; padding:0">
            <?php foreach ($articles as $article): ?>
            <li style="margin-bottom:0.8rem">
                <b><?= h($article['nama_peraturan'] . ' ' . $article['nomor_pasal'] . ' Ayat ' . $article['poin_ayat']) ?></b><br>
                <span style="color:#444"><?= nl2br(h($article['isi_ayat'])) ?></span>
            </li>
            <?php endforeach; ?>
        </ol>
        <?php else: ?>
        <p style="color:#888; font-style:italic; margin-bottom:1.2rem">Belum ada dasar pasal.</p>
        <?php endif; ?>

        <p style="margin-bottom:0.5rem">
            Surat ini berlaku sejak <b><?= h($record['tgl_mulai'] ?: '-') ?></b> hingga <b><?= h($record['tgl_selesai'] ?: '-') ?></b>.
        </p>
        <p style="margin-bottom:1.5rem">
            Demikian surat ini diterbitkan untuk diperhatikan dan ditindaklanjuti dengan sebaik-baiknya.
        </p>
        <div style="
            border-top: 1px solid #e0e4ea;
            padding-top: 0.8rem;
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: #555;
        ">
            <b>Tembusan:</b> <?= h($record['cc_kepada'] ?: '-') ?>
        </div>
    </div>
    <h3>Tanggal Proses Surat</h3>
    <div class="scroll">
        <table style="min-width:0">
            <thead>
                <tr>
                    <th>Tahap</th>
                    <th>Tanggal dan Jam</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach (
                    [
                        'Pengajuan' => 'tgl_pengajuan',
                        'Diproses ER/IR' => 'tgl_diproses',
                        'Dikirim ke Cabang' => 'tgl_simpan_kirim',
                        'Konfirmasi Dicetak Cabang' => 'cetak_dikonfirmasi',
                        'Diterima ER/IR' => 'tgl_terima',
                    ]
                    as $label => $key
                ):
                ?>
                <tr>
                    <td><?= h($label) ?></td>
                    <td><?= h($record[$key] ?: 'Belum') ?></td>
                    <td><?= h($key === 'cetak_dikonfirmasi' && $record[$key] ? ($record['cetak_oleh'] ?: '-') : '-') ?>
                    </td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section>
