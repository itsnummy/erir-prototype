(() => {
    'use strict';
    const preview = document.querySelector('.panggilan-preview');
    const sheet = document.querySelector('.panggilan-letter');
    const content = document.querySelector('.panggilan-sheet-content');
    if (!preview || !sheet || !content) return;

    function fitContent() {
        content.style.zoom = '1';
        content.style.width = '100%';
        const style = getComputedStyle(sheet);
        const available =
            sheet.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom) - 2;
        let scale = 1;
        for (let i = 0; i < 6; i++) {
            const height = content.scrollHeight * scale;
            if (height <= available) break;
            scale *= available / height;
            content.style.zoom = String(scale);
            content.style.width = `${100 / scale}%`;
        }
    }
    function fitPreview() {
        const scale = Math.min(1, preview.clientWidth / sheet.offsetWidth);
        sheet.style.transform = `scale(${scale})`;
        preview.style.height = `${sheet.offsetHeight * scale}px`;
    }
    fitContent();
    fitPreview();
    window.addEventListener('resize', fitPreview);
    window.addEventListener('beforeprint', fitContent);
    document.fonts.ready.then(() => {
        fitContent();
        fitPreview();
    });
})();
