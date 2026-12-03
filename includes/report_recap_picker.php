<div class="report-toolbar">
    <details class="recap-picker">
        <summary class="btn">Kolom Surat</summary>
        <div class="recap-options"><input
                id="columnSearch"
                type="search"
                placeholder="Cari kolom"
                aria-label="Cari kolom surat"
            ><label><input
                    id="allColumns"
                    type="checkbox"
                > Semua Kolom</label>
            <div class="recap-column-list"><?php
            
            foreach ($reportColumns as $key => $label):
            ?>
                <label><input
                        type="checkbox"
                        name="columns[]"
                        value="<?= h($key) ?>"
                        <?= in_array($key, $defaultColumns, true) ? 'checked' : '' ?>
                    > <?= h($label) ?></label><?php
                    
                    endforeach;
                    ?>
            </div>
            <?php
            
            if (isset($recapRows)):
            ?>
            <strong>Baris pada halaman ini</strong><label><input
                    type="checkbox"
                    id="allRows"
                    checked
                > Semua Baris</label><?php
                
                foreach ($recapRows as $recapRow):
                ?>
            <label><input
                    type="checkbox"
                    name="selected[]"
                    value="<?= (int) $recapRow[$recapRowIdKey] ?>"
                    checked
                > <?= h($recapRow[$recapRowLabelKey] . ' / ' . $recapRow['nama']) ?></label><?php
                
                    endforeach;
                endif;
                ?>
            <span
                id="selectionCount"
                aria-live="polite"
            ></span>
        </div>
    </details>
    <?php
    
    if (!empty($reportToolbarTabs)) {
        require __DIR__ . '/request_tabs_view.php';
    }
    ?>
    <div class="report-toolbar-actions"><button
            name="format"
            value="xlsx"
        >Ekspor Excel</button><button
            name="format"
            value="print"
        >Cetak Rekap</button></div>
</div>
