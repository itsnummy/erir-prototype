(() => {
    const dialog = document.getElementById('warning-request-dialog');
    if (!dialog) return;
    const form = dialog.querySelector('form');
    const reason = document.getElementById('warning-request-reason');
    const submit = document.getElementById('warning-request-submit');
    const close = document.getElementById('warning-request-close');
    let opener = null;

    document.querySelectorAll('[data-warning-action]').forEach((button) => {
        button.addEventListener('click', () => {
            opener = button;
            form.reset();
            const cancelling = button.dataset.warningAction === 'cancel';
            document.getElementById('warning-request-ticket').value = button.dataset.ticket;
            document.getElementById('warning-request-action').value = cancelling ? 'cancel' : 'receive';
            document.getElementById('warning-request-code').textContent = button.dataset.ticketCode;
            document.getElementById('warning-request-letter').textContent = button.dataset.letter;
            document.getElementById('warning-request-employee').textContent = button.dataset.employee;
            document.getElementById('warning-request-title').textContent = cancelling
                ? 'Batalkan Surat' : 'Konfirmasi Terima Berkas';
            document.getElementById('warning-request-message').textContent = cancelling
                ? 'Surat akan dibatalkan. Nomor surat tidak dapat digunakan ulang.'
                : 'Pastikan berkas fisik surat bertanda tangan sudah diterima ER/IR.';
            document.getElementById('warning-request-reason-field').hidden = !cancelling;
            reason.disabled = !cancelling;
            reason.required = cancelling;
            submit.disabled = false;
            submit.className = cancelling ? 'danger' : 'primary';
            submit.textContent = cancelling ? 'Batalkan Surat' : 'Konfirmasi Terima Berkas';
            dialog.showModal();
            (cancelling ? reason : close).focus();
        });
    });
    close.addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => opener?.focus());
    form.addEventListener('submit', () => { submit.disabled = true; });
})();
