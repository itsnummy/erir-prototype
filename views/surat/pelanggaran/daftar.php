<section class="panel">
    <h3>Daftar Permohonan Surat Teguran dan Peringatan</h3>
    <form
        method="get"
        class="inline"
    ><input
            type="hidden"
            name="page"
            value="surat"
        ><input
            type="hidden"
            name="tab"
            value="<?= h($activeRequestTab) ?>"
        ><label>Nama / NIK Karyawan / No Tiket <input
                name="keyword"
                value="<?= h($_GET['keyword'] ?? '') ?>"
                placeholder="Nama, K0001, atau nomor tiket"
            ></label><button>Tampilkan Data</button><a
            class="btn"
            href="?page=surat"
        >Reset</a></form>
</section>
<section class="panel table-panel"><?php

$requestListPage = 'surat';
require __DIR__ . '/../../../includes/request_tabs_view.php';
?>
    <p class="muted">Verifikasi permohonan dan konfirmasi penerimaan berkas langsung dari daftar.
        Berkas yang sudah dikonfirmasi tersedia pada filter Berkas Diterima.</p>
    <h3>Daftar Permohonan (<?= (int) $ticketTotal ?>)</h3>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th style="text-align:center">No Tiket</th>
                    <th style="text-align:center">Tgl Pengajuan</th>
                    <th style="text-align:center">NIK</th>
                    <th style="text-align:center">Nama</th>
                    <th style="text-align:center">Jabatan</th>
                    <th style="text-align:center">Cabang</th>
                    <th style="text-align:center">Keterangan Permohonan</th>
                    <th style="text-align:center">Status</th>
                    <th style="text-align:center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                
                foreach ($rows as $r):
                    $needsVerification = empty($r['tgl_simpan_kirim']) &&
                        in_array($r['status_tiket'], ['Belum Diproses', 'Diproses'], true) &&
                        !letterExpired($r);
                    $detailLabel = $needsVerification
                        ? ($r['status_tiket'] === 'Diproses' ? 'Lanjut Verifikasi' : 'Verifikasi')
                        : 'Lihat Detail';
                    $canReceive = $r['id_surat'] && $r['tgl_simpan_kirim'] &&
                        $r['status_tiket'] === 'Pengajuan TTD' &&
                        in_array($r['status_surat'], ['Terbit', 'Revisi'], true);
                ?>
                <tr>
                    <td><?= h($r['kode_tiket']) ?></td>
                    <td><?= h($r['tgl_pengajuan']) ?></td>
                    <td><?= h($r['nik']) ?></td>
                    <td><?= h($r['nama']) ?></td>
                    <td><?= h($r['jabatan'] ?: '-') ?></td>
                    <td><?= h($r['nama_cabang']) ?></td>
                    <td class="violation-cell"><?= nl2br(h($r['ket_pemohon'] ?: '-')) ?></td>
                    <td><?php
                    
                    echo statusBadge($r['status_tiket'], $r['tgl_terima'] ?? null);
                    if (!empty($r['cetak_dikonfirmasi'])):
                    ?>
                        <small class="print-confirmation">Sudah dicetak</small><?php
                        
                        endif;
                        ?>
                    </td>
                    <td class="tools"><div class="warning-request-actions"><a
                            class="btn small"
                            href="?<?=
                                h(
                                    http_build_query(
                                        array_merge($_GET, [
                                            'page' => 'surat',
                                            'id' => $r['id_tiket'],
                                        ]),
                                    ),
                                )
                            ?>"
                        ><?= h($detailLabel) ?></a><?php
                        
                        if ($r['id_surat']):
                        ?>
                        <a
                            class="btn small"
                            href="?<?=
                                h(
                                    http_build_query(
                                        array_merge($_GET, [
                                            'page' => 'print',
                                            'id' => $r['id_tiket'],
                                        ]),
                                    ),
                                )
                            ?>"
                            target="_blank"
                            rel="noopener"
                        >Pratinjau Surat</a><?php
                        
                        endif;
                        ?>
                        <?php if ($canReceive): ?>
                            <button
                                type="button"
                                class="btn small"
                                data-warning-action="receive"
                                data-ticket="<?= (int) $r['id_tiket'] ?>"
                                data-ticket-code="<?= h($r['kode_tiket']) ?>"
                                data-letter="<?= h($r['no_surat']) ?>"
                                data-employee="<?= h($r['nama']) ?>"
                                aria-haspopup="dialog"
                            >Terima Berkas</button>
                        <?php endif; ?>
                        <?php
                        if ($r['id_surat'] && $r['status_surat'] !== 'Dibatalkan' && !letterExpired($r)):
                        ?>
                            <button
                                type="button"
                                class="btn small"
                                data-warning-action="cancel"
                                data-ticket="<?= (int) $r['id_tiket'] ?>"
                                data-ticket-code="<?= h($r['kode_tiket']) ?>"
                                data-letter="<?= h($r['no_surat'] ?: 'Belum diterbitkan') ?>"
                                data-employee="<?= h($r['nama']) ?>"
                                title="Tindakan lainnya: Batalkan Surat"
                                aria-label="Batalkan surat untuk <?= h($r['kode_tiket']) ?>"
                                aria-haspopup="dialog"
                            >&#8942;</button>
                        <?php endif; ?>
                    </div></td>
                </tr>
                <?php
                
                endforeach;
                if (!$rows):
                ?>
                <tr>
                    <td
                        colspan="9"
                        class="muted"
                    >Tidak ada permohonan pada tab dan pencarian ini.</td>
                </tr><?php
                
                endif;
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php

require __DIR__ . '/../../../includes/report_pagination.php';
require __DIR__ . '/../../../includes/warning_request_dialog.php';
