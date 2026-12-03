(() => {
    const employee = document.getElementById('panggilan-employee');
    const form = document.getElementById('panggilan-request');
    if (!employee || !form) return;
    const send = form.querySelector('[name="tanggal_kirim"]');
    const schedule = document.getElementById('panggilan-schedule');
    const holidays = new Set(JSON.parse(document.getElementById('panggilan-calendar').textContent));
    const fmt = (date) =>
        `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(
            date.getDate(),
        ).padStart(2, '0')}`;
    function updateSchedule() {
        if (!send.value || !employee.value) {
            schedule.value = '';
            return;
        }
        const date = new Date(`${send.value}T12:00:00`);
        const ho = employee.dataset.branch_code === 'HO';
        for (let count = 0; count < 3;) {
            date.setDate(date.getDate() + 1);
            if (date.getDay() !== 0 && (!ho || date.getDay() !== 6) && !holidays.has(fmt(date)))
                count++;
        }
        schedule.value = fmt(date);
    }
    const toggle = document.getElementById('panggilan-range-toggle');
    const range = document.getElementById('panggilan-range');
    toggle?.addEventListener('click', () => {
        range.hidden = !range.hidden;
        toggle.setAttribute('aria-expanded', String(!range.hidden));
        if (!range.hidden) document.getElementById('panggilan-range-start').focus();
    });
    document.getElementById('panggilan-range-apply')?.addEventListener('click', () => {
        const start = document.getElementById('panggilan-range-start').value;
        const end = document.getElementById('panggilan-range-end').value;
        if (!start || !end || end < start || end > send.value) {
            document.getElementById('panggilan-range-error').textContent =
                'Isi rentang yang valid, tidak melewati tanggal kirim.';
            return;
        }
        form.querySelector('[name="tanggal_mangkir_mulai"]').value = start;
        form.querySelector('[name="tanggal_mangkir_selesai"]').value = end;
        document.getElementById('panggilan-periode').textContent =
            `${start.split('-').reverse().join('/')} - ${end.split('-').reverse().join('/')}`;
        document.getElementById('panggilan-range-error').textContent = '';
        range.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
    });
    let historyRequest;
    async function updateEmployee() {
        document.getElementById('panggilan-selected-nik').value = employee.dataset.nik || '';
        for (const key of ['nama', 'nik', 'jabatan', 'cabang'])
            document.getElementById(`panggilan-${key}`).value = employee.dataset[key] || '';
        form.querySelector('[name="nama_penandatangan"]').value = employee.dataset.signer || '';
        form.querySelector('[name="jabatan_penandatangan"]').value =
            employee.dataset.signer_position || '';
        updateSchedule();
        const history = document.getElementById('panggilan-history');
        if (!history) return;
        historyRequest?.abort();
        if (!employee.value) {
            history.replaceChildren();
            return;
        }
        historyRequest = new AbortController();
        const request = historyRequest;
        history.textContent = 'Memuat histori pemanggilan...';
        try {
            const response = await fetch(
                `?page=pemanggilan_history&nik_ktp=${encodeURIComponent(employee.value)}`,
                { signal: request.signal },
            );
            if (!response.ok) throw new Error();
            const html = await response.text();
            if (!request.signal.aborted) history.innerHTML = html;
        } catch (error) {
            if (error.name !== 'AbortError')
                history.textContent =
                    'Histori gagal dimuat. Pilih kembali karyawan untuk mencoba lagi.';
        }
    }
    send.addEventListener('input', updateSchedule);
    employee.addEventListener('change', updateEmployee);
    form.addEventListener('submit', (event) => {
        if (
            !form.querySelector('[name="tanggal_mangkir_mulai"]').value ||
            !form.querySelector('[name="tanggal_mangkir_selesai"]').value
        ) {
            event.preventDefault();
            if (range) {
                range.hidden = false;
                toggle.setAttribute('aria-expanded', 'true');
                document.getElementById('panggilan-range-error').textContent =
                    'Pilih dan terapkan periode ketidakhadiran.';
                document.getElementById('panggilan-range-start').focus();
            }
            return;
        }
        const confirmMsg = form.dataset.confirm;
        if (confirmMsg && !window.confirm(confirmMsg)) {
            event.preventDefault();
        }
    });
    form.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && range && !range.hidden) {
            range.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            toggle.focus();
        }
    });
    updateSchedule();
})();
