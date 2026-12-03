<div class="warning-signatures" aria-label="Tanda tangan atasan karyawan">
    <p class="warning-signatures-date">
        <?= h($record['nama_cabang']) ?>, <?= h($record['tgl_terbit'] ?: '-') ?>
    </p>
    <div class="warning-signatures-grid">
        <?php foreach (['Atasan 1', 'Atasan 2', 'Atasan 3'] as $supervisor): ?>
            <div class="warning-signature">
                <p><?= h($supervisor) ?></p>
                <div class="warning-signature-space" aria-hidden="true"></div>
                <p class="warning-signature-name">(Nama <?= h($supervisor) ?>)</p>
                <p>Jabatan <?= h($supervisor) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
