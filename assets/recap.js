(() => {
    const form = document.getElementById('recapForm');
    if (!form) return;
    const rows = [...form.elements].filter((x) => x.name === 'selected[]'),
        columns = [...form.querySelectorAll('[name="columns[]"]')];
    const allRows = document.getElementById('allRows'),
        allColumns = document.getElementById('allColumns');
    const table = document.querySelector('[data-recap-table]'),
        hasFixedData = table?.dataset.recapFixedData === '1';
    function sync(items, all) {
        const count = items.filter((x) => x.checked).length;
        all.checked = items.length > 0 && count === items.length;
        all.indeterminate = count > 0 && count < items.length;
        return count;
    }
    function update() {
        if (table) {
            columns.forEach((input) =>
                table.querySelectorAll('[data-recap-key]').forEach((cell) => {
                    if (cell.dataset.recapKey === input.value) cell.hidden = !input.checked;
                }),
            );
            const empty = table.querySelector('[data-recap-empty]');
            if (empty)
                empty.colSpan =
                    columns.filter((input) => input.checked).length +
                    Number(table.dataset.recapFixedCols ?? 2);
            if (table.dataset.recapExpandable === '1')
                table.classList.toggle(
                    'expanded-recap',
                    columns.some((input) => input.checked),
                );
        }
        document.getElementById('selectionCount').textContent =
            sync(rows, allRows) + ' dari ' + rows.length + ' baris dipilih';
        sync(columns, allColumns);
    }
    allRows.addEventListener('change', () => {
        rows.forEach((x) => (x.checked = allRows.checked));
        update();
    });
    allColumns.addEventListener('change', () => {
        columns.forEach((x) => (x.checked = allColumns.checked));
        update();
    });
    [...rows, ...columns].forEach((x) => x.addEventListener('change', update));
    document.getElementById('columnSearch').addEventListener('input', (event) => {
        const term = event.target.value.toLocaleLowerCase('id');
        columns.forEach(
            (x) =>
                (x.parentElement.hidden = !x.parentElement.textContent
                    .toLocaleLowerCase('id')
                    .includes(term)),
        );
    });
    form.addEventListener('submit', (event) => {
        if (!rows.some((x) => x.checked) || (!hasFixedData && !columns.some((x) => x.checked))) {
            event.preventDefault();
            alert('Pilih minimal satu baris data dan satu kolom rekap.');
        }
    });
    update();
})();
