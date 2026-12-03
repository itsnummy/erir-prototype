(() => {
    'use strict';
    const list = document.querySelector('.panggilan-worklist');
    if (!list) return;
    const openers = new WeakMap();
    function openDialog(dialog, opener) {
        if (!dialog || dialog.open) return;
        openers.set(dialog, opener);
        dialog.querySelector('form').reset();
        dialog.querySelector('[data-save]').disabled = false;
        if (!dialog.classList.contains('delivery-dialog')) updateChoice(dialog);
        dialog.showModal();
    }
    function openConfirmation(id, opener) {
        openDialog(
            document.getElementById(`konfirmasi-${id}`),
            opener || list.querySelector(`[data-confirm="${id}"]`),
        );
    }
    function openDelivery(id, opener) {
        openDialog(
            document.getElementById(`unggah-${id}`),
            opener || list.querySelector(`[data-delivery="${id}"]`),
        );
    }
    function updateChoice(dialog) {
        const result = dialog.querySelector('[name="hasil_kehadiran"]:checked')?.value;
        const attended = result === 'Hadir';
        dialog.querySelector('[data-attended]').hidden = !attended;
        dialog.querySelectorAll('[data-attended] input').forEach((input) => {
            input.disabled = !attended;
            input.required = attended;
        });
        dialog.querySelector('[data-absent]').hidden = result !== 'Tidak Hadir';
        const save = dialog.querySelector('[data-save]');
        save.disabled = !result;
        save.textContent = 'Simpan Konfirmasi';
    }
    list.querySelectorAll('[data-confirm]').forEach((button) =>
        button.addEventListener('click', () => openConfirmation(button.dataset.confirm, button)),
    );
    list.querySelectorAll('[data-delivery]').forEach((button) =>
        button.addEventListener('click', () => openDelivery(button.dataset.delivery, button)),
    );
    list.querySelectorAll('.attendance-dialog').forEach((dialog) => {
        dialog.addEventListener('close', () => openers.get(dialog)?.focus());
        dialog
            .querySelectorAll('[data-close]')
            .forEach((button) => button.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('keydown', (event) => {
            if (event.key !== 'Tab') return;
            const controls = [
                ...dialog.querySelectorAll('a[href],button,input,select,textarea,[tabindex]'),
            ].filter(
                (control) =>
                    !control.matches(':disabled') &&
                    control.tabIndex >= 0 &&
                    control.getClientRects().length,
            );
            const first = controls[0],
                last = controls[controls.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });
        if (!dialog.classList.contains('delivery-dialog'))
            dialog.addEventListener('change', () => updateChoice(dialog));
        dialog.querySelector('form').addEventListener('submit', () => {
            dialog.querySelector('[data-save]').disabled = true;
        });
    });
    const openHash = () => {
        const match = location.hash.match(/^#(konfirmasi|unggah)-(\d+)$/);
        if (match) (match[1] === 'konfirmasi' ? openConfirmation : openDelivery)(match[2]);
    };
    openHash();
    window.addEventListener('hashchange', openHash);
})();
