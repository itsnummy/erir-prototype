<dialog id="warning-request-dialog" class="warning-request-modal" aria-labelledby="warning-request-title">
    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <input type="hidden" name="id_tiket" id="warning-request-ticket">
        <input type="hidden" name="action" id="warning-request-action">
        <h3 id="warning-request-title"></h3>
        <dl>
            <dt>Nomor Tiket</dt><dd id="warning-request-code"></dd>
            <dt>Nomor Surat</dt><dd id="warning-request-letter"></dd>
            <dt>Nama Karyawan</dt><dd id="warning-request-employee"></dd>
        </dl>
        <p id="warning-request-message"></p>
        <label id="warning-request-reason-field" hidden>
            Alasan Pembatalan
            <textarea id="warning-request-reason" name="alasan" rows="3" disabled></textarea>
        </label>
        <div class="actions">
            <button type="button" class="btn" id="warning-request-close">Kembali</button>
            <button type="submit" id="warning-request-submit"></button>
        </div>
    </form>
</dialog>
<script
    src="assets/warning-request-actions.js?v=<?= filemtime(__DIR__ . '/../assets/warning-request-actions.js') ?>"
    defer
></script>
