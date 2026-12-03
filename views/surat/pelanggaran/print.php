<?php
if ($page === 'print' && $record) {
    if (me()['role'] === 'PIMPINAN') {
        http_response_code(403);
        die('Pimpinan hanya dapat melihat riwayat pembinaan.');
    }
    if (!er() && !branchPrintAvailable($record)) {
        http_response_code(403);
        die('Pencetakan terkunci atau revisi belum dikirim ER/IR.');
    }
    if (letterExpired($record) && !er()) {
        http_response_code(403);
        die('Masa berlaku surat telah berakhir. Pencetakan tidak tersedia.');
    }
    if (!$record['id_surat']) {
        die('Surat belum memiliki draf.');
    }
    if ($record['status_surat'] === 'Draf' && !er()) {
        die('Draf hanya dapat dilihat oleh ER/IR.');
    }
    $ps = all(
        ('SELECT isi_pelanggaran FROM detail_pelanggaran WHERE id_surat=? '
            . 'ORDER BY urutan_poin'),
        [$record['id_surat']],
    );
    $as = all(
        ('SELECT p.nomor_pasal,a.poin_ayat,a.isi_ayat FROM surat_dasar_pasal x JOIN '
            . 'ayat_pasal a ON a.id_ayat=x.id_ayat JOIN pasal_peraturan p ON '
            . 'p.id_pasal=a.id_pasal WHERE x.id_surat=? ORDER BY x.no_urut'),
        [$record['id_surat']],
    );
?>
<!doctype html>
<html lang="id">
    <meta charset="utf-8">
    <title>
        <?= h(empty($record['tgl_simpan_kirim']) ? 'Draf - belum bernomor' : $record['no_surat']) ?>
    </title>
    <link
        rel="stylesheet"
        href="assets/style.css?v=<?= filemtime(__DIR__ . '/../../../assets/style.css') ?>"
    >
    <body class="paper">
        <div class="noprint"><?php
        if (er()):
            $previewBack = $_GET;
            unset($previewBack['from_report']);
            $previewBack['page'] = ($_GET['from_report'] ?? '') === '1' ? 'laporan' : 'surat';
        ?>
            <a href="?<?= h(http_build_query($previewBack)) ?>">Kembali</a><span>Pratinjau
                Surat</span><?php
                else:
                ?>
            <button onclick="window.print()">Cetak / Simpan sebagai PDF</button><a
                href="index.php?page=riwayat"
            >Kembali</a><small>Template sementara untuk validasi, bukan surat resmi.</small><?php
            endif;
            ?>
        </div>
        <article class="letter">
            <header>
                <h2>LOGO PERUSAHAAN</h2>
                <p>KOP SURAT PERUSAHAAN (CONTOH)</p>
                <hr>
            </header>
            <h3><?= h(strtoupper($record['nama_ket'])) ?></h3>
            <p class="center">Nomor:
                <?= h(empty($record['tgl_simpan_kirim']) ? 'Belum diterbitkan' : $record['no_surat']) ?>
            </p>
            <p>Kepada Yth. <b><?= h($record['nama']) ?></b><br>NIK:
                <?= h($record['nik']) ?><br>Cabang: <?= h($record['nama_cabang']) ?><br>Jabatan:
                <?= h($record['jabatan']) ?></p>
            <p>Sehubungan dengan hasil pembinaan dan pemeriksaan atas hal berikut:</p>
            <ol><?php
            foreach ($ps as $p):
            ?>
                <li><?= nl2br(h($p['isi_pelanggaran'])) ?></li><?php
                endforeach;
                ?>
            </ol>
            <p>Dengan mengacu kepada Peraturan Perusahaan:</p>
            <ol><?php
            foreach ($as as $a):
            ?>
                <li><?= h($a['nomor_pasal'] . ' ayat ' . $a['poin_ayat'] . ' — ' . $a['isi_ayat']) ?>
                </li><?php
                endforeach;
                ?>
            </ol>
            <p>Surat ini berlaku sejak <b><?= h($record['tgl_mulai']) ?></b> hingga
                <b><?= h($record['tgl_selesai']) ?></b>.</p>
            <p>Demikian surat ini diterbitkan untuk diperhatikan dan ditindaklanjuti dengan
                sebaik-baiknya.</p>
            <?php require __DIR__ . '/../../../includes/warning_signatures.php'; ?>
            <p class="muted">Tembusan: <?= h($record['cc_kepada'] ?: '-') ?></p><?php
            if (in_array($record['status_surat'], ['Dibatalkan', 'Draf'], true)):
            ?>
            <div class="watermark">
                <?= h($record['status_surat'] === 'Draf' ? 'DRAF' : 'DIBATALKAN') ?></div><?php
                endif;
                ?>
        </article>
    </body>
</html><?php
    exit();
}
