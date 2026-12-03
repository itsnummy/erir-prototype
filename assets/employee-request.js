document.getElementById('emp').addEventListener('change', (event) => {
    const employee = event.target;
    const data = employee.dataset;
    const fields = {
        'employee-name': 'nama',
        'employee-nik': 'nik',
        branch: 'cabang',
        dept: 'dept',
        position: 'jabatan',
        manager: 'manager',
    };
    for (const [id, key] of Object.entries(fields))
        document.getElementById(id).value = data[key] || '';
    const notice = document.getElementById('pendingRequestNotice');
    notice.textContent = data.pending || '';
    notice.hidden = !data.pending;
    document.getElementById('requestSubmit').disabled = !employee.value || !!data.pending;
});
document.getElementById('requestSubmit').disabled = !document.getElementById('emp').value;
