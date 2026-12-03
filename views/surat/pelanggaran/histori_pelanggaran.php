<?php
if ($previousDetails):
?>
<div class="full subpanel">
    <h3>Histori Pasal dan Pelanggaran Sebelumnya (FR-08)</h3>
    <p class="muted">Hanya tingkat SP aktif tertinggi yang digunakan sebagai dasar pertimbangan.
        Surat aktif pada tanggal terbit <?= h($historyDate) ?>. Dasar pasal yang masih berlaku
        otomatis dipilih saat pertama membuka pengajuan baru. Riwayat ini hanya keterangan dan tidak
        mengubah poin pelanggaran baru.</p>
    <?php
    foreach ($previousDetails as $previous):
    ?>
    <div><b><?= h($previous['no_surat']) ?></b> <small>Berlaku <?= h($previous['tgl_mulai']) ?> s.d.
            <?= h($previous['tgl_selesai']) ?></small>
        <p>Karyawan sebelumnya telah diberikan surat <?= h($previous['no_surat']) ?> atas
            pelanggaran dengan dasar:</p>
        <ul><?php
        foreach ($previous['articles'] as $article):
        ?>
            <li><?php
            echo h(
                $article['nomor_pasal'] .
                    ' ayat ' .
                    $article['poin_ayat'] .
                    ': ' .
                    $article['isi_ayat'],
            );
            if (
                $article['berlaku_mulai'] > $historyDate ||
                $article['berlaku_selesai'] < $historyDate
            ):
            ?>
                <strong>(Dokumen tidak berlaku pada tanggal terbit baru; tidak dipilih
                    otomatis.)</strong><?php
                    endif;
                    ?>
            </li><?php
            endforeach;
            ?>
        </ul>
        <b>Keterangan pelanggaran sebelumnya:</b>
        <ol><?php
        foreach ($previous['points'] as $point):
        ?>
            <li><?= nl2br(h($point['isi_pelanggaran'])) ?></li><?php
            endforeach;
            ?>
        </ol>
    </div>
    <?php
    endforeach;
    ?>
</div>
<?php
endif;
