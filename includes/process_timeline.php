<div class="subpanel"><b>Riwayat Proses Surat</b>
    <div class="process-timeline">
        <?php
        
        foreach (
            [
                'Diajukan' => 'tgl_pengajuan',
                'Diproses ER/IR' => 'tgl_diproses',
                'Dikonfirmasi Dicetak Cabang' => 'cetak_dikonfirmasi',
                'Diterima ER/IR' => 'tgl_terima',
            ]
            as $label => $field
        ):
        ?>
        <div><b><?= h($label) ?></b><br><?php
        
        echo h($record[$field] ?: 'Belum');
        if ($field === 'cetak_dikonfirmasi' && !empty($record[$field])):
        ?>
            <br><small>Oleh: <?= h($record['cetak_oleh']) ?></small><?php
            
            endif;
            ?>
        </div><?php
        
        endforeach;
        ?>
    </div>
</div>
