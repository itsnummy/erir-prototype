<?php
// Caller supplies the permitted employees; search never expands that scope.
$searchRows = [];
$searchSelectionField = $searchId === 'panggilan-employee' ? 'panggilan-nama' : 'employee-name';
foreach ($searchEmployees as $e) {
    $searchRows[] = [
        'identity' => $e['nik_ktp'],
        'nik' => $e['nik'],
        'nama' => $e['nama'],
        'jabatan' => $e['jabatan'] ?? '',
        'cabang' => $e['nama_cabang'] ?? '',
        'dept' => $e['nama_dept'] ?? '',
        'manager' => $e['nama_atasan'] ?? '',
        'signer' => $e['nama_penandatangan'] ?? '',
        'pending' => $e['pending'] ?? '',
        'branch_code' => $e['kode_cabang'] ?? '',
        'signer_position' => $e['jabatan_penandatangan'] ?? '',
    ];
}
?>
<div
    class="full employee-search"
    data-employee-search
    data-target="<?= h($searchId) ?>"
    data-selection-field="<?= h($searchSelectionField) ?>"
>
    <label for="<?= h($searchId) ?>-query">Nama / NIK Karyawan</label>
    <div class="inline"><input
            type="text"
            id="<?= h($searchId) ?>-query"
            placeholder="Klik untuk memilih, atau ketik nama/NIK"
            autocomplete="off"
        ><button
            type="button"
            data-search-button
        >Daftar Karyawan</button></div>
    <p
        class="muted"
        data-search-status
        role="status"
        aria-live="polite"
    >Klik kolom untuk melihat daftar karyawan, atau ketik nama/NIK.</p>
    <div
        class="scroll"
        data-search-results
        hidden
    ></div>
    <script
        type="application/json"
        data-search-data
    >
        <?= json_encode(
            $searchRows,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT |
            JSON_UNESCAPED_UNICODE,
        ) ?>
    </script>
</div>
