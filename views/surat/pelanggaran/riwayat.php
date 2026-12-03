<?php
$revisions = $record['id_surat']
    ? all(
        ('SELECT r.*,u.nama FROM riwayat_perubahan_surat r LEFT JOIN users u ON '
            . 'u.id_user=r.id_user WHERE r.id_surat=? ORDER BY r.nomor_revisi DESC,r.id '
            . 'DESC'),
        [$record['id_surat']],
    )
    : [];
$prints = all(
    ("SELECT l.*,u.nama FROM audit_log l LEFT JOIN users u ON u.id_user=l.id_user "
        . "WHERE l.entitas='transaksi_permohonan' AND l.id_entitas=? AND "
        . "l.aksi='CETAK' ORDER BY l.waktu DESC,l.id DESC"),
    [$record['id_tiket']],
);
$cancellations = $record['id_surat']
    ? all(
        ('SELECT r.*,u.nama FROM riwayat_pembatalan_surat r LEFT JOIN users u ON '
            . 'u.id_user=r.id_user WHERE r.id_surat=? ORDER BY r.id DESC'),
        [$record['id_surat']],
    )
    : [];
if ($revisions):
?>
<section class="panel">
    <h3>Riwayat Perubahan / Revisi</h3>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Revisi</th>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody><?php
            foreach ($revisions as $revision):
            ?>
                <tr>
                    <td><?= h($revision['nomor_revisi']) ?></td>
                    <td><?= h($revision['tgl_revisi']) ?></td>
                    <td><?= h($revision['nama'] ?? '-') ?></td>
                    <td><?= nl2br(h($revision['alasan_revisi'])) ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section><?php
endif;
if ($prints):
?>
<section class="panel">
    <h3>Riwayat Cetak SP</h3>
    <p class="muted">Mencatat penggunaan tombol Cetak SP, termasuk cetak ulang.</p>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                </tr>
            </thead>
            <tbody><?php
            foreach ($prints as $print):
            ?>
                <tr>
                    <td><?= h($print['waktu']) ?></td>
                    <td><?= h($print['nama'] ?? '-') ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section><?php
endif;
if ($cancellations):
?>
<section class="panel">
    <h3>Riwayat Pembatalan</h3><?php
    foreach ($cancellations as $cancellation):
    ?>
    <p><?= h($cancellation['tgl_batal'] . ' - ' . ($cancellation['nama'] ?? '-')) ?><br><?=
        nl2br(h($cancellation['alasan_batal']))
    ?>
    </p><?php
    endforeach;
    ?>
</section><?php
endif;
