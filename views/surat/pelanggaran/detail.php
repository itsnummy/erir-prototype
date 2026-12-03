<?php
require __DIR__ . '/../../../includes/letter_detail.php';
?>
<section class="panel">
    <div
        class="inline"
        style="justify-content:space-between"
    >
        <h3>Verifikasi / Proses Tiket: <?= h($record['kode_tiket']) ?></h3><a
            class="btn"
            href="?<?= h(http_build_query(array_diff_key(array_merge($_GET, ['page' => 'surat']), ['id' => true]))) ?>"
        >← Daftar Permohonan</a>
    </div>
    <div class="summary">
        <div><b>Pemohon:</b> <?= h($record['pemohon']) ?></div>
        <div><b>Karyawan:</b> <?= h($record['nama'] . ' / ' . $record['nik']) ?></div>
        <div><b>Cabang:</b> <?= h($record['nama_cabang']) ?></div>
        <div><b>Departemen / Jabatan:</b>
            <?= h($record['nama_dept'] . ' / ' . $record['jabatan']) ?></div>
        <div><b>Status tiket:</b>
            <?= statusBadge($record['status_tiket'], $record['tgl_terima'] ?? null) ?></div>
        <div><b>Nomor surat:</b>
            <?= h($numberLocked ? $record['no_surat'] : 'Belum diterbitkan (draf)') ?></div>
        <div><b>Histori SP aktif:</b>
            <?= h(implode(', ', array_column($prev, 'no_surat')) ?: 'Belum ada') ?></div>
    </div>
    <?php
    require __DIR__ . '/../../../includes/process_timeline.php';
    ?>
    <div class="request-evidence">
        <div class="subpanel"><b>Keterangan Pemohon </b>
            <p><?= nl2br(h($record['ket_pemohon'])) ?></p><small>Tanggal kejadian:
                <?= h($record['tgl_kejadian']) ?></small>
        </div>
        <div class="subpanel"><b>Dokumen Pendukung Pemohon</b>
            <p><?php
            if ($record['bukti_pendukung']):
            ?>
                <a
                    class="btn"
                    href="file.php?id=<?= (int) $record['id_tiket'] ?>"
                    target="_blank"
                    rel="noopener"
                >Lihat Dokumen Pendukung</a><?php
                else:
                ?>
                <span class="muted">Tidak ada dokumen pendukung yang dilampirkan.</span><?php
                endif;
                ?>
            </p>
        </div>
    </div>
    <?php
    $readOnly = $storedReadOnly;
    $isRevision = in_array($record['status_surat'], ['Terbit', 'Revisi'], true);
    if (letterExpired($record)):
    ?>
    <div class="notice">Masa berlaku surat telah berakhir pada <?= h($record['tgl_selesai']) ?>.
        Surat hanya dapat dilihat sebagai detail.</div><?php
        endif;
        if ($letterError):
        ?>
    <div
        class="notice"
        role="alert"
    >Perubahan belum tersimpan. Isian Anda ditampilkan kembali untuk diperbaiki.
        <?= h($letterError) ?></div><?php
        endif;
        ?>
    <form
        id="letterForm"
        method="post"
        class="form-grid"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="id_tiket"
            value="<?= $record['id_tiket'] ?>"
        >
        <fieldset
            class="full letter-fields"
            <?= $readOnly ? 'disabled' : '' ?>
        >
            <legend>Penyusunan surat ER/IR</legend>
            <div class="form-grid">
                <label>Jenis Peringatan Final<?php
                if ($numberLocked):
                ?>
                    <input
                        type="hidden"
                        name="id_jenis_surat"
                        value="<?= h($record['id_jenis_surat']) ?>"
                    ><?php
                    endif;
                    ?>
                    <select
                        name="id_jenis_surat"
                        id="jenis"
                        required
                        <?= $numberLocked ? 'disabled' : '' ?>
                    ><?php
                    foreach ($types as $t):
                    ?>
                        <option
                            value="<?= $t['id_jenis_surat'] ?>"
                            data-months="<?= $t['mb'] ?>"
                            <?=
                            !in_array((int) $t['id_jenis_surat'], $allowed, true) &&
                                !($numberLocked && $record['id_jenis_surat'] == $t['id_jenis_surat'])
                                    ? 'disabled'
                                    : ''
                            ?>
                            <?= $defaultType == $t['id_jenis_surat'] ? 'selected' : '' ?>
                        ><?= h($t['nama_ket']) ?></option><?php
                        endforeach;
                        ?>
                    </select><?php
                    if ($numberLocked):
                    ?>
                    <small>Jenis surat dikunci sejak Simpan &amp; Kirim pertama.</small><?php
                    endif;
                    echo letterFieldError('id_jenis_surat');
                    ?>
                </label>
                <label>Tanggal Terbit<input
                        name="tgl_terbit"
                        type="date"
                        id="terbit"
                        value="<?= h($docdate) ?>"
                        required
                    ><?= letterFieldError('tgl_terbit') ?></label>
                <label>Bulan Surat<input
                        name="bulan_surat"
                        type="number"
                        min="1"
                        max="12"
                        <?= !empty($record['tgl_simpan_kirim']) ? 'readonly' : '' ?>
                        value="<?= h($record['bulan_surat'] ?: date('n')) ?>"
                        required
                    ><small
                        class="muted"><?=
                        !empty($record['tgl_simpan_kirim'])
                            ? 'Bulan nomor surat dikunci sejak Simpan & Kirim.'
                            : ('Nomor resmi dibuat sesuai bulan pilihan saat Simpan & Kirim '
                                . 'pertama. Draf masih dapat diubah.')
                        ?></small><?= letterFieldError('bulan_surat') ?></label>
                <label>Tanggal Mulai Berlaku<input
                        name="tgl_mulai"
                        type="date"
                        id="mulai"
                        value="<?= h($record['tgl_mulai'] ?: date('Y-m-d')) ?>"
                        required
                    ><?= letterFieldError('tgl_mulai') ?></label>
                <label>Tanggal Selesai Berlaku<input
                        name="tgl_selesai"
                        type="date"
                        id="selesai"
                        value="<?=
                        h(
                            $record['tgl_selesai'] ?:
                            date('Y-m-d', strtotime('+' . ($defaultType == 1 ? 3 : 6) . ' months')),
                        )
                        ?>"
                        required
                    ><?= letterFieldError('tgl_selesai') ?></label>
                <div class="full form-section">
                    <h4>Dasar Pelanggaran (Pasal dan Ayat)</h4>
                    <p class="muted">Cari berdasarkan nomor atau nama pasal, lalu pilih ayat.
                        Gunakan Tambah Pasal/Ayat untuk memasukkan lebih dari satu dasar (SP2 ke
                        atas maksimal 3 ayat). Pasal berdasarkan periode tanggal terbit.</p>
                    <label>Cari Pasal<input
                            id="pasalCari"
                            list="listPasal"
                            autocomplete="off"
                            placeholder="Ketik nomor atau judul pasal"
                        ></label><datalist id="listPasal"><?php
                        foreach ($pasals as $p):
                        ?>
                        <option value="<?= h($p['nomor_pasal'] . ' — ' . $p['tentang_pasal']) ?>">
                        </option><?php
                        endforeach;
                        ?>
                    </datalist>
                    <label>Nomor / Judul Pasal<select id="pasal">
                            <option value="">Pilih pasal dahulu</option><?php
                            foreach ($pasals as $p):
                            ?>
                            <option
                                value="<?= $p['id_pasal'] ?>"
                                data-number="<?= h($p['nomor_pasal']) ?>"
                            ><?= h($p['nomor_pasal'] . ' — ' . $p['tentang_pasal']) ?></option><?php
                            endforeach;
                            ?>
                        </select></label>
                    <label>Ayat<select
                            id="ayat"
                            disabled
                        >
                            <option value="">Pilih pasal dahulu</option>
                        </select></label><button
                        class="btn"
                        type="button"
                        id="tambahAyat"
                    >+ Tambah Pasal / Ayat</button>
                    <p
                        id="articleStatus"
                        role="status"
                        aria-live="polite"
                    ></p><button
                        type="button"
                        class="btn"
                        id="retryArticles"
                        hidden
                    >Coba Lagi</button><?= letterFieldError('ayat') ?><div
                        class="subpanel"
                        id="selectedList"
                    ><b>Dasar pasal terpilih</b>
                        <ol id="selectedAyat"></ol>
                    </div>
                    <div id="hiddenAyat"></div>
                </div>
                <div class="full form-section">
                    <h4>Keterangan Pelanggaran ER/IR (maksimal 3 poin)</h4>
                    <p class="muted">Isi hasil verifikasi ER/IR. Poin tercetak sebagai daftar
                        bernomor.</p><?= letterFieldError('poin') ?><div id="poinFields"><?php
                        foreach ($pts ?: [['isi_pelanggaran' => '']] as $i => $pt):
                        ?>
                        <div class="poinrow"><label for="poin-<?= $i ?>">Poin pelanggaran
                                <?= $i + 1 ?><textarea
                                    id="poin-<?= $i ?>"
                                    name="poin[]"
                                    rows="2"
                                ><?= h($pt['isi_pelanggaran']) ?></textarea></label><button
                                type="button"
                                class="btn removePoin"
                                aria-label="Hapus poin pelanggaran <?= $i + 1 ?>"
                            >Hapus</button></div><?php
                            endforeach;
                            ?>
                    </div><button
                        type="button"
                        class="btn"
                        id="addPoin"
                    >Tambah Poin</button>
                    <p
                        id="pointStatus"
                        role="status"
                        aria-live="polite"
                    ></p>
                </div>
                <?php
                require __DIR__ . '/histori_pelanggaran.php';
                ?>
                <label>CC kepada<input
                        maxlength="200"
                        name="cc_kepada"
                        value="<?= h($record['cc_kepada']) ?>"
                        placeholder="Tembusan"
                    ><?= letterFieldError('cc_kepada') ?></label>
                <?php
                if (in_array($record['status_surat'], ['Terbit', 'Revisi'], true)):
                ?>
                <label>Alasan Revisi<textarea
                        name="alasan_revisi"
                        rows="2"
                        required
                    ><?= h($record['alasan_revisi'] ?? '') ?></textarea><?=
                        letterFieldError('alasan_revisi')
                    ?></label><?php
                    endif;
                    ?>
                <div class="actions full"><?php
                if (!$readOnly):
                ?>
                    <button
                        type="submit"
                        name="action"
                        value="save_letter"
                    ><?= $isRevision ? 'SIMPAN REVISI' : 'SIMPAN DRAF' ?></button><?php
                    if ($record['status_surat'] !== 'Dibatalkan'):
                    ?>
                    <button
                        class="primary"
                        type="submit"
                        name="action"
                        value="send_letter"
                    ><?= $isRevision ? 'SIMPAN & KIRIM REVISI' : 'SIMPAN & KIRIM' ?></button><?php
                        endif;
                    endif;
                    if ($record['id_surat']):
                    ?>
                    <a
                        class="btn"
                        href="?page=print&id=<?= $record['id_tiket'] ?>"
                        target="_blank"
                    >Pratinjau Surat</a><?php
                    endif;
                    ?>
                </div>
            </div>
        </fieldset>
    </form>
</section>
<?php
require __DIR__ . '/riwayat.php';
if (
    empty($record['tgl_simpan_kirim']) &&
    in_array($record['status_tiket'], ['Belum Diproses', 'Diproses'], true)
) {
    require __DIR__ . '/histori_karyawan.php';
}
?>
<script
    type="application/json"
    id="letterConfig"
>
    <?= json_encode(
        ['isRevision' => $isRevision, 'readOnly' => $readOnly, 'selected' => $selectedEntries],
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT,
    ) ?>
</script>
<script
    src="assets/letter-detail.js?v=<?= filemtime(__DIR__ . '/../../../assets/letter-detail.js') ?>"
    defer
></script>

