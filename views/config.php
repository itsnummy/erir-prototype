<?php
if ($page === 'config' && er()):
?>
<section class="panel">
    <h3>Pengaturan Batas Waktu</h3>
    <form
        method="post"
        class="filters"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="config"
        >
        <?php
        foreach (
            all(
                ('SELECT * FROM konfigurasi_sistem WHERE kunci IN '
                    . '("deadline_hari_kerja","toleransi_hari_kerja")'),
            )
            as $c
        ):
        ?>
        <label><?= h($c['keterangan']) ?><input
                type="number"
                min="0"
                max="365"
                name="<?= h($c['kunci']) ?>"
                value="<?= h($c['nilai']) ?>"
            ></label><?php
            endforeach;
            ?>
        <div class="actions"><button>Simpan Konfigurasi</button></div>
    </form>
    <p class="muted">ST/SP menggunakan lima hari kerja. Pemanggilan menghitung jadwal H+3 dari
        tanggal kirim: Cabang Senin–Sabtu, HO Senin–Jumat; libur nasional dan cuti bersama dilewati.
        Konfirmasi kehadiran tersedia setelah bukti pengiriman lengkap tanpa batas buka/tutup
        tanggal. Reminder cabang tetap pukul 12.00
        dan 16.00 pada hari H; eskalasi ke ER/IR mulai H+1 pukul 08.00 WIB. Tenggat kirim salinan dan
        bukti kirim ke HO adalah H+3 hari kalender dari tanggal kirim surat.</p>
</section>
<section class="panel">
    <h3>Kalender Libur Nasional dan Cuti Bersama</h3>
    <form
        method="post"
        class="filters"
    ><input
            type="hidden"
            name="csrf"
            value="<?= csrf() ?>"
        ><input
            type="hidden"
            name="action"
            value="holiday_save"
        ><label>Tanggal<input
                type="date"
                name="tanggal"
                required
            ></label><label>Keterangan<input
                name="keterangan"
                maxlength="200"
                required
                placeholder="Nama libur nasional atau cuti bersama"
            ></label>
        <div class="actions"><button>Simpan Hari Libur</button></div>
    </form>
    <p class="muted">Gunakan tanggal yang sama untuk memperbarui keterangan. Perubahan kalender
        memengaruhi tenggat seluruh surat.</p>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody><?php
            require_once __DIR__ . '/../includes/pemanggilan.php';
            $holidays = all('SELECT * FROM kalender_libur ORDER BY tanggal');
            foreach ($holidays as $holiday):
            ?>
                <tr>
                    <td><?= h(panggilanFormatTanggal($holiday['tanggal'])) ?></td>
                    <td><?= h($holiday['keterangan']) ?></td>
                    <td>
                        <form method="post"><input
                                type="hidden"
                                name="csrf"
                                value="<?= csrf() ?>"
                            ><input
                                type="hidden"
                                name="tanggal"
                                value="<?= h($holiday['tanggal']) ?>"
                            ><button
                                name="action"
                                value="holiday_delete"
                            >Hapus Hari Libur</button></form>
                    </td>
                </tr><?php
                endforeach;
                if (!$holidays):
                ?>
                <tr>
                    <td colspan="3">Belum ada hari libur. Tambahkan kalender resmi agar tenggat
                        memperhitungkan hari libur dan cuti bersama.</td>
                </tr><?php
                endif;
                ?>
            </tbody>
        </table>
    </div>
</section>
<section class="panel">
    <h3>Kotak Notifikasi Email (SIMULASI)</h3>
    <p>Email berikut dicatat untuk pengujian, belum dikirim melalui SMTP.</p>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Tiket</th>
                    <th>Tujuan</th>
                    <th>Subjek dan isi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach (
                    all(
                        ('SELECT n.*,t.kode_tiket FROM notifikasi_email n LEFT JOIN '
                            . 'transaksi_permohonan t ON t.id_tiket=n.id_tiket ORDER BY n.id DESC LIMIT 80'),
                    )
                    as $n
                ):
                ?>
                <tr>
                    <td><?= h($n['created_at']) ?></td>
                    <td><?= h(!empty($n['id_pemanggilan']) ? 'PG-' . $n['id_pemanggilan'] : $n['kode_tiket']) ?>
                    </td>
                    <td><?= h($n['tujuan']) ?></td>
                    <td>
                        <details>
                            <summary><?= h($n['subjek']) ?></summary>
                            <p><?= panggilanNotificationHtml($n['pesan']) ?></p>
                        </details>
                    </td>
                    <td><?= h($n['status']) ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section>
<section class="panel">
    <h3>Audit Log</h3>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aksi</th>
                    <th>Entitas</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody><?php
            foreach (
                all(
                    ('SELECT l.*,u.nama FROM audit_log l LEFT JOIN users u ON u.id_user=l.id_user '
                        . 'ORDER BY l.id DESC LIMIT 80'),
                )
                as $l
            ):
            ?>
                <tr>
                    <td><?= h($l['waktu']) ?></td>
                    <td><?= h($l['nama']) ?></td>
                    <td><?= h($l['aksi']) ?></td>
                    <td><?= h($l['entitas']) ?></td>
                    <td><?= h($l['id_entitas']) ?></td>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</section><?php
endif;
