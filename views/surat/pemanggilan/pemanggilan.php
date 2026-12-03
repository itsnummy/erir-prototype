<?php
require_once __DIR__ . '/../../../includes/pemanggilan.php';
require_once __DIR__ . '/../../../includes/organisasi.php';
if (isset($detailRecord)) {
    require __DIR__ . '/pemanggilan_detail.php';
    return;
}
if (er() && empty($_GET['lanjut'])) {
    require __DIR__ . '/pemanggilan_erir.php';
    return;
}
$input = $_SESSION['panggilan_input'] ?? [];
unset($_SESSION['panggilan_input']);
$source = null;
$editing = null;
if (!empty($_GET['lanjut'])) {
    $source = panggilanRecord($_GET['lanjut']);
    $error = $source
        ? (er()
            ? panggilanSpecialError($source)
            : ((int) $source['tingkat'] === 1
                ? panggilanContinuationError($source)
                : 'Panggilan kedua dibuat pemohon dari panggilan pertama.'))
        : 'Surat asal tidak tersedia.';
    if ($error) {
        echo '<p class="notice">' . h($error) . '</p>';
        return;
    }
    $successor = panggilanSuccessor($source);
    if ($successor) {
        echo ('<section class="panel"><p>Surat lanjutan sudah dibuat. Tidak dibuat surat '
            . 'duplikat.</p><a class="btn" href="?page=') .
            (er() ? 'pemanggilan&detail=' : 'pemanggilan_print&id=') .
            (int) $successor['id_permohonan'] .
            '">Lihat surat lanjutan</a></section>';
        return;
    }
    $input = array_replace($source, [
        'nik_ktp' => $source['nik_ktp'],
        'tingkat' => (int) $source['tingkat'] + 1,
        'tanggal_kirim' => $input['tanggal_kirim'] ?? date('Y-m-d'),
    ]);
} elseif (!empty($_GET['edit']) && !er()) {
    $editing = panggilanRecord($_GET['edit']);
    if (
        !$editing ||
        $editing['status_permohonan'] !== 'Ditolak' ||
        (int) $editing['tingkat'] !== 1
    ) {
        echo '<p class="notice">Perbaikan tidak tersedia.</p>';
        return;
    }
    $input = array_replace($editing, $input, ['nik_ktp' => $editing['nik_ktp'], 'tingkat' => 1]);
}
$employees = all(
    ('SELECT k.*,c.nama_cabang FROM karyawan k JOIN cabang c '
        . 'USING(kode_cabang) WHERE ') .
        panggilanActiveEmployeeSql() .
        (!canAccessEmployeeBranches()
            ? ' AND k.kode_cabang=' . db()->quote(me()['kode_cabang'])
            : '') .
        ' ORDER BY k.nama',
);
foreach ($employees as &$employee) {
    try {
        $employee = array_replace($employee, employeeOrganization($employee));
    } catch (RuntimeException $e) {
        $employee['nama_penandatangan'] = '';
        $employee['jabatan_penandatangan'] = '';
    }
}
unset($employee);
$selected = null;
$identity =
    $source['nik_ktp'] ?? ($editing['nik_ktp'] ?? ($_GET['nik_ktp'] ?? ($input['nik_ktp'] ?? '')));
foreach ($employees as $employee) {
    if ($employee['nik_ktp'] === $identity) {
        $selected = $employee;
    }
}
if ($source && $selected) {
    $selected = array_replace(
        $selected,
        array_intersect_key(
            $source,
            array_flip([
                'nama',
                'jabatan',
                'kode_cabang',
                'nama_cabang',
                'nama_penandatangan',
                'jabatan_penandatangan',
                'tempat_pemanggilan',
            ]),
        ),
    );
}
$level = $source ? (int) $source['tingkat'] + 1 : 1;
$send = $input['tanggal_kirim'] ?? date('Y-m-d');
$range = !empty($input['tanggal_mangkir_mulai'])
    ? date('d/m/Y', strtotime($input['tanggal_mangkir_mulai'])) .
        ' - ' .
        date('d/m/Y', strtotime($input['tanggal_mangkir_selesai']))
    : '';
?>
<link
    rel="stylesheet"
    href="assets/pemanggilan-form.css?v=<?= filemtime(__DIR__ . '/../../../assets/pemanggilan-form.css') ?>"
>
<section class="panel panggilan-request-panel">
    <h3><?=
    $source
        ? 'Buat Surat Panggilan ' . $level
        : ($editing
            ? 'Perbaiki Permohonan'
            : 'Permohonan Panggilan Pertama')
    ?></h3>
    <?php
    if ($source):
    ?>
    <p class="panggilan-form-intro">Referensi: <?= h($source['no_surat']) ?>. <?=
    er()
            ? 'Surat ketiga bersifat opsional.'
            : 'Surat kedua langsung terbit tanpa verifikasi ulang ER/IR.'
    ?> Hanya tanggal kirim yang
        dapat diubah.</p><?php
        elseif ($editing):
        ?>
    <div class="notice"><?= nl2br(h($editing['catatan_validasi'])) ?></div><?php
    else:
    ?>
    <p class="panggilan-form-intro">Identitas dan jadwal terisi otomatis. Panggilan pertama
        memerlukan verifikasi ER/IR.</p><?php
        endif;
        ?>
    <form
        method="post"
        enctype="multipart/form-data"
        class="form-grid"
        id="panggilan-request"
        data-confirm="<?= h($source ? 'Konfirmasi dan buat surat pemanggilan kedua? Pastikan data sudah benar sebelum melanjutkan.' : ($editing ? 'Kirim ulang perbaikan permohonan ini?' : 'Kirim permohonan pemanggilan ke ER/IR? Pastikan semua data sudah benar.')) ?>"
    >
        <input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="<?= $editing ? 'panggilan_resubmit' : 'panggilan_request' ?>"
        ><input
            type="hidden"
            name="tingkat"
            value="<?= $level ?>"
        >
        <?php
        if ($editing):
        ?>
        <input
            type="hidden"
            name="id_permohonan"
            value="<?= (int) $editing['id_permohonan'] ?>"
        ><?php
        endif;
        if ($source):
        ?>
        <input
            type="hidden"
            name="id_permohonan_sebelumnya"
            value="<?= (int) $source['id_permohonan'] ?>"
        ><?php
        endif;
        ?>
        <input
            type="hidden"
            name="nik_ktp"
            id="panggilan-employee"
            value="<?= h($selected['nik_ktp'] ?? '') ?>"
            data-nama="<?= h($selected['nama'] ?? '') ?>"
            data-branch_code="<?= h($selected['kode_cabang'] ?? '') ?>"
        ><input
            type="hidden"
            name="selected_nik"
            id="panggilan-selected-nik"
            value="<?= h($selected['nik'] ?? '') ?>"
        >
        <?php
        if (!$source && !$editing):
            $searchEmployees = $employees;
            $searchId = 'panggilan-employee';
            $searchSelected = $selected;
            require __DIR__ . '/../../../includes/employee_search.php';
        endif;
        ?>
        <label>Nama karyawan<input
                id="panggilan-nama"
                readonly
                value="<?= h($selected['nama'] ?? '') ?>"
            ></label><label>NIK karyawan<input
                id="panggilan-nik"
                readonly
                value="<?= h($selected['nik'] ?? '') ?>"
            ></label>
        <label>Jabatan<input
                id="panggilan-jabatan"
                readonly
                value="<?= h($selected['jabatan'] ?? '') ?>"
            ></label><label>Cabang karyawan<input
                id="panggilan-cabang"
                readonly
                value="<?= h($selected['nama_cabang'] ?? '') ?>"
            ></label>
        <div class="panggilan-period-field"><label id="panggilan-periode-label">Periode
                ketidakhadiran</label><?php
                if (!$source):
                ?>
            <button
                type="button"
                id="panggilan-range-toggle"
                aria-expanded="false"
                aria-controls="panggilan-range"
                aria-labelledby="panggilan-periode-label panggilan-periode"
            ><span
                    id="panggilan-periode"><?= h($range ?: 'Pilih rentang tanggal') ?></span></button><?php
                    else:
                    ?>
            <output
                id="panggilan-periode"
                class="panggilan-readonly-range"
                aria-labelledby="panggilan-periode-label"
            ><?= h($range) ?></output><?php
            endif;
            ?>
            <input
                type="hidden"
                name="tanggal_mangkir_mulai"
                value="<?= h($input['tanggal_mangkir_mulai'] ?? '') ?>"
            ><input
                type="hidden"
                name="tanggal_mangkir_selesai"
                value="<?= h($input['tanggal_mangkir_selesai'] ?? '') ?>"
            >
            <?php
            if (!$source):
            ?>
            <div
                id="panggilan-range"
                hidden
            >
                <div class="inline"><label>Tanggal mulai<input
                            type="date"
                            id="panggilan-range-start"
                            value="<?= h($input['tanggal_mangkir_mulai'] ?? '') ?>"
                        ></label><label>Tanggal akhir<input
                            type="date"
                            id="panggilan-range-end"
                            value="<?= h($input['tanggal_mangkir_selesai'] ?? '') ?>"
                        ></label><button
                        type="button"
                        id="panggilan-range-apply"
                    >Terapkan</button></div>
                <p
                    id="panggilan-range-error"
                    role="status"
                ></p>
            </div><?php
            endif;
            ?>
        </div>
        <?php
        if (!$source && !$editing):
        ?>
        <label>Bukti pendukung<input
                type="file"
                name="bukti[]"
                multiple
                required
                accept=".pdf,.jpg,.jpeg,.png"
            ><small>1–5 berkas PDF/JPG/PNG, maksimal 3 MB per berkas.</small></label><?php
            else:
            ?>
        <div class="panggilan-existing-files"><span>Bukti pendukung</span><small>Menggunakan
                lampiran yang sudah tersimpan.</small></div><?php
                endif;
                ?>
        <label>Tanggal kirim surat<input
                type="date"
                name="tanggal_kirim"
                required
                min="<?= date('Y-m-d') ?>"
                value="<?= h($send) ?>"
            ></label>
        <label>Tanggal panggilan<input
                type="date"
                id="panggilan-schedule"
                readonly
                value="<?= $selected ? h(panggilanSchedule($send, $selected['kode_cabang'])) : '' ?>"
            ><small>Otomatis H+3 hari kerja.</small></label>
        <label>Nama penandatangan<input
                name="nama_penandatangan"
                readonly
                value="<?= h($selected['nama_penandatangan'] ?? '') ?>"
            ></label><label>Jabatan penandatangan<input
                name="jabatan_penandatangan"
                readonly
                value="<?= h($selected['jabatan_penandatangan'] ?? '') ?>"
            ></label>
        <label>Keterangan permohonan<textarea
                name="alasan_pemanggilan"
                required
                <?= $source ? 'readonly' : '' ?>
                rows="2"
            ><?= h($input['alasan_pemanggilan'] ?? '') ?></textarea></label>
                <div class="actions full"><button><?=
        $source
            ? 'Konfirmasi dan Buat Surat'
            : ($editing
                ? 'Kirim Ulang Perbaikan'
                : 'Kirim Permohonan ke ER/IR')
        ?></button></div>
    </form>
</section>
<script
    type="application/json"
    id="panggilan-calendar"
>
    <?= json_encode(array_column(all('SELECT tanggal FROM kalender_libur'), 'tanggal'),
        JSON_HEX_TAG) ?>
</script>
<?php
if (!er()):
?>
<div id="panggilan-history"><?php
if ($selected) {
    $rows = panggilanRows($selected['nik_ktp']);
    $historyReference = true;
    require __DIR__ . '/pemanggilan_histori.php';
}
?>
</div><?php
endif;
?>
<script
    src="assets/pemanggilan.js?v=<?= filemtime(__DIR__ . '/../../../assets/pemanggilan.js') ?>"
    defer
></script>
<script
    src="assets/employee-search.js?v=<?= filemtime(__DIR__ . '/../../../assets/employee-search.js') ?>"
    defer
></script>