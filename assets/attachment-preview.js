(() => {
    const input = document.getElementById('bukti');
    if (!input) return;
    const remove = document.getElementById('removeAttachment');
    const status = document.getElementById('attachmentStatus');
    const preview = document.getElementById('attachmentPreview');
    let url;

    function clear() {
        preview.replaceChildren();
        preview.hidden = true;
        if (url) URL.revokeObjectURL(url);
        url = undefined;
        remove.hidden = true;
        status.textContent = '';
        status.hidden = true;
    }

    input.addEventListener('change', () => {
        clear();
        const file = input.files[0];
        if (!file) return;
        const extension = file.name.split('.').pop().toLowerCase();
        if (!['pdf', 'jpg', 'jpeg', 'png'].includes(extension) || file.size > 3 * 1024 * 1024) {
            input.value = '';
            status.textContent = 'Pilih file PDF/JPG/PNG dengan ukuran maksimal 3 MB.';
            status.hidden = false;
            return;
        }
        url = URL.createObjectURL(file);
        status.textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
        status.hidden = false;
        remove.hidden = false;
        const media = document.createElement(extension === 'pdf' ? 'iframe' : 'img');
        media.src = url;
        if (extension === 'pdf') media.title = `Preview ${file.name}`;
        else media.alt = `Preview ${file.name}`;
        const link = document.createElement('a');
        link.href = url;
        link.target = '_blank';
        link.rel = 'noopener';
        link.textContent = 'Buka preview di tab baru';
        preview.append(media, link);
        preview.hidden = false;
    });

    remove.addEventListener('click', () => {
        input.value = '';
        clear();
        status.textContent = 'File dibatalkan. Silakan pilih file lain jika diperlukan.';
        status.hidden = false;
        input.focus();
    });
    input.form.addEventListener('reset', clear);
    window.addEventListener('pagehide', clear);
})();
