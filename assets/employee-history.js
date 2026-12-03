(() => {
    const employee = document.getElementById('emp');
    const title = document.getElementById('employeeHistoryTitle');
    const body = document.getElementById('employeeHistoryBody');
    const notice = document.getElementById('employeeHistoryNotice');
    const retry = document.getElementById('employeeHistoryRetry');
    let controller;

    function message(text) {
        const cell = document.createElement('td');
        cell.colSpan = 6;
        cell.className = 'muted';
        cell.textContent = text;
        const row = document.createElement('tr');
        row.append(cell);
        body.replaceChildren(row);
        notice.textContent = text;
    }

    async function loadHistory() {
        if (controller) controller.abort();
        retry.hidden = true;
        title.textContent = 'Histori Pembinaan Karyawan';
        if (!employee.value) {
            message('Pilih karyawan untuk melihat histori pembinaan.');
            return;
        }
        title.textContent += ` — ${employee.dataset.label || employee.value}`;
        message('Memuat histori pembinaan...');
        controller = new AbortController();
        const current = controller;
        try {
            const params = new URLSearchParams({
                page: 'employee_history',
                employee: employee.value,
            });
            const response = await fetch(`index.php?${params}`, {
                signal: current.signal,
                cache: 'no-store',
            });
            if (!response.ok) throw new Error('History unavailable');
            const data = await response.json();
            if (current.signal.aborted) return;
            if (!Array.isArray(data.rows)) throw new Error('Invalid history');
            if (!data.rows.length) {
                message('Belum ada riwayat pembinaan.');
                return;
            }
            const rows = data.rows.map((letter) => {
                const row = document.createElement('tr');
                for (const key of ['number', 'type', 'reasons', 'start', 'end', 'status']) {
                    const cell = document.createElement('td');
                    cell.textContent = letter[key];
                    if (key === 'reasons') {
                        cell.className = 'violation-cell';
                        cell.style.whiteSpace = 'pre-line';
                    }
                    row.append(cell);
                }
                return row;
            });
            body.replaceChildren(...rows);
            notice.textContent = `${rows.length} riwayat pembinaan ditemukan.`;
        } catch (error) {
            if (current.signal.aborted) return;
            message('Histori gagal dimuat. Silakan coba lagi.');
            retry.hidden = false;
        }
    }
    employee.addEventListener('change', loadHistory);
    retry.addEventListener('click', loadHistory);
    loadHistory();
})();
