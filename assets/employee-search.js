document.querySelectorAll('[data-employee-search]').forEach((widget) => {
    const target = document.getElementById(widget.dataset.target);
    const query = widget.querySelector('input');
    const results = widget.querySelector('[data-search-results]');
    const status = widget.querySelector('[data-search-status]');
    const employees = JSON.parse(widget.querySelector('[data-search-data]').textContent);
    const selectionField = widget.dataset.selectionField;
    function choose(employee) {
        target.value = employee?.identity || '';
        for (const key of [
            'nik',
            'nama',
            'jabatan',
            'cabang',
            'dept',
            'manager',
            'signer',
            'pending',
            'branch_code',
            'signer_position',
        ])
            target.dataset[key] = employee?.[key] || '';
        target.dataset.label = employee ? `${employee.nik} - ${employee.nama}` : '';
        query.setCustomValidity(employee ? '' : 'Cari dan pilih karyawan pada hasil pencarian.');
        target.dispatchEvent(new Event('change'));
    }
    function search() {
        const term = query.value.trim().toLocaleLowerCase('id');
        results.replaceChildren();
        const matches = employees.filter((e) =>
            `${e.nama} ${e.nik}`.toLocaleLowerCase('id').includes(term),
        );
        results.hidden = false;
        status.textContent = matches.length
            ? `${matches.length} karyawan ditemukan. Pilih nama karyawan yang sesuai.`
            : 'Karyawan tidak ditemukan dalam cakupan akses akun Anda. Periksa nama, NIK, atau cabang akun.';
        if (!matches.length) return;
        const table = document.createElement('table');
        const header = table.createTHead().insertRow();
        for (const label of ['NIK', 'Nama', 'Jabatan', 'Cabang']) {
            const th = document.createElement('th');
            th.textContent = label;
            header.append(th);
        }
        const body = table.createTBody();
        for (const employee of matches) {
            const row = body.insertRow();
            row.insertCell().textContent = employee.nik;
            const name = row.insertCell();
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'employee-choice';
            button.textContent = employee.nama;
            button.setAttribute('aria-label', `Pilih ${employee.nama}, ${employee.nik}`);
            button.addEventListener('click', () => {
                query.value = selectionField ? '' : `${employee.nik} - ${employee.nama}`;
                choose(employee);
                results.hidden = true;
                status.textContent = selectionField
                    ? ''
                    : `Dipilih: ${employee.nama} / ${employee.nik} / ${employee.cabang}`;
                if (selectionField) document.getElementById(selectionField)?.focus();
            });
            name.append(button);
            row.insertCell().textContent = employee.jabatan || '-';
            row.insertCell().textContent = employee.cabang || '-';
        }
        results.append(table);
    }
    widget.querySelector('[data-search-button]').addEventListener('click', search);
    query.addEventListener('focus', search);
    query.addEventListener('click', search);
    query.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            search();
        }
        if (event.key === 'Escape') results.hidden = true;
    });
    query.addEventListener('input', () => {
        choose(null);
        search();
    });
    document.addEventListener('click', (event) => {
        if (!widget.contains(event.target)) results.hidden = true;
    });
    target.form.addEventListener('submit', (event) => {
        if (!target.value) {
            event.preventDefault();
            query.setCustomValidity('Cari dan pilih karyawan pada hasil pencarian.');
            query.reportValidity();
        }
    });
    const initial = employees.find((e) => e.identity === target.value);
    if (initial) choose(initial);
});
