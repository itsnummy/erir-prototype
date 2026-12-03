<?php
if ($page === 'permohonan' && !er()):
?>
<section class="panel">
    <h3>Form Permohonan ST/SP</h3>
    <form
        method="post"
        enctype="multipart/form-data"
        class="form-grid stsp-request"
        onsubmit="return confirm(
            'KONFIRMASI PENGIRIMAN PERMOHONAN\n\nPastikan identitas karyawan, '
            +             'jenis surat yang diusulkan, tanggal kejadian, dan keterangan '
            +             'pelanggaran telah diisi dengan benar. Pastikan bukti pendukung yang '
            +             'dilampirkan, apabila ada, sesuai dengan kejadian dan dapat dibaca '
            +             'dengan jelas.\n\nDengan memilih OK, Anda menyatakan telah memeriksa '
            +             'dan mengonfirmasi kebenaran data serta kesesuaian bukti pendukung '
            +             'untuk dikirim kepada ER/IR.\n\nPilih Batal apabila masih terdapat '
            +             'data atau bukti yang perlu diperiksa atau diperbaiki.\n\nApakah Anda '
            +             'yakin akan mengirim permohonan ini?'
        )"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="request"
        ><input
            type="hidden"
            name="nik_terlapor"
            id="emp"
        ><?php
        $searchEmployees = $emps;
        foreach ($searchEmployees as &$searchEmployee) {
            $pending = pendingEmployeeRequest($searchEmployee['nik_ktp']);
            $searchEmployee['pending'] = $pending ? pendingRequestMessage($pending) : '';
        }
        unset($searchEmployee);
        $searchId = 'emp';
        $searchSelected = null;
        require __DIR__ . '/../../../includes/employee_search.php';
        ?>
        <div class="full stsp-section-title">Data Karyawan</div>
        <label for="employee-name">Nama Karyawan
            <input id="employee-name" readonly>
        </label>
        <label for="employee-nik">NIK Karyawan
            <input id="employee-nik" readonly>
        </label>
        <label for="position">Jabatan
            <input id="position" readonly>
        </label>
        <label for="branch">Cabang
            <input id="branch" readonly>
        </label>
        <label for="dept">Departemen
            <input id="dept" readonly>
        </label>
        <label for="manager">Atasan
            <input id="manager" readonly>
        </label>

        <div class="full stsp-section-title">Rincian Permohonan</div>
        <label for="request-type">Jenis ST/SP (usulan)
            <select id="request-type" name="jenis_usulan">
                <?php foreach ($types as $t): ?>
                    <option value="<?= $t['id_jenis_surat'] ?>"><?= h($t['nama_ket']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label for="request-date">Tanggal Kejadian
            <input id="request-date" name="tgl_kejadian" required type="date">
        </label>
        <label for="request-description">Keterangan Pemohon
            <textarea
                id="request-description"
                required
                name="ket_pemohon"
                rows="3"
                placeholder="Jelaskan kejadian sebagai bahan verifikasi ER/IR."
            ></textarea>
        </label>
        <div class="attachment-field"><label for="bukti">Bukti Pendukung (PDF/JPG/PNG, maks. 3
                MB)</label>
            <div class="attachment-controls"><input
                    id="bukti"
                    type="file"
                    name="bukti"
                    accept=".pdf,.jpg,.jpeg,.png"
                    aria-describedby="attachmentStatus"
                ><button
                    id="removeAttachment"
                    type="button"
                    hidden
                >Hapus</button></div>
            <p
                id="attachmentStatus"
                role="status"
                aria-live="polite"
                hidden
            ></p>
            <div
                id="attachmentPreview"
                class="attachment-preview"
                hidden
            ></div>
        </div>
        <p
            id="pendingRequestNotice"
            class="notice full"
            role="status"
            hidden
        ></p>
        <div class="actions full"><button
                id="requestSubmit"
                type="submit"
            >SIMPAN & KIRIM PERMOHONAN</button></div>
    </form>
    <script
        src="assets/employee-request.js?v=<?= filemtime(__DIR__ . '/../../../assets/employee-request.js') ?>"
        defer
    ></script>
    <script
        src="assets/attachment-preview.js?v=<?= filemtime(__DIR__ . '/../../../assets/attachment-preview.js') ?>"
        defer
    ></script>
</section>
<section
    class="panel table-panel"
    aria-labelledby="employeeHistoryTitle"
>
    <h3 id="employeeHistoryTitle">Histori Pembinaan Karyawan</h3>
    <p
        id="employeeHistoryNotice"
        class="muted"
        role="status"
        aria-live="polite"
    >Pilih karyawan untuk melihat histori pembinaan.</p>
    <button
        id="employeeHistoryRetry"
        type="button"
        hidden
    >Coba Lagi</button>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Nomor Surat</th>
                    <th>Jenis ST/SP</th>
                    <th>Pelanggaran</th>
                    <th>Mulai Berlaku</th>
                    <th>Selesai Berlaku</th>
                    <th>Status Surat</th>
                </tr>
            </thead>
            <tbody id="employeeHistoryBody">
                <tr>
                    <td
                        colspan="6"
                        class="muted"
                    >Pilih karyawan untuk melihat histori pembinaan.</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
<script
    src="assets/employee-history.js?v=<?= filemtime(__DIR__ . '/../../../assets/employee-history.js') ?>"
    defer
></script>
<script
    src="assets/employee-search.js?v=<?= filemtime(__DIR__ . '/../../../assets/employee-search.js') ?>"
    defer
></script><?php
endif;
