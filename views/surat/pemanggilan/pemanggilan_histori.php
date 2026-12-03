<section class="panel table-panel">
    <h3><?= h($historyHeading ?? 'Histori Pemanggilan Karyawan') ?></h3>
    <div class="scroll">
        <table class="panggilan-history-table">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Cabang</th>
                    <th>Dept</th>
                    <th>Jabatan</th>
                    <th>No Surat</th>
                    <th>Periode Mangkir</th>
                    <th>Status Kehadiran Karyawan</th><?php
                    if (er() || empty($historyReference)):
                    ?>
                    <th>Aksi</th><?php
                    endif;
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($rows as $r):
                    $employeeInfo = one(
                        ('SELECT d.nama_dept FROM karyawan k LEFT JOIN departemen d '
                            . 'USING(kode_dept) WHERE k.nik_ktp=?'),
                        [$r['nik_ktp']],
                    );
                ?>
                <tr id="panggilan-<?= (int) $r['id_permohonan'] ?>">
                    <td><?= h($r['nik']) ?></td>
                    <td><?= h($r['nama']) ?></td>
                    <td><?= h($r['nama_cabang']) ?></td>
                    <td><?= h($employeeInfo['nama_dept'] ?? '-') ?></td>
                    <td><?= h($r['jabatan'] ?? '-') ?></td>
                    <td><?= panggilanNumber($r) ?></td>
                    <td><?=
                    h(
                            panggilanFormatTanggal($r['tanggal_mangkir_mulai']) .
                                ' s.d. ' .
                                panggilanFormatTanggal($r['tanggal_mangkir_selesai']),
                        )
                    ?></td>
                    <td><?php
                    require __DIR__ . '/pemanggilan_kehadiran.php';
                    ?>
                    </td><?php
                    if (er()):
                    ?>
                    <td><?php
                    if (panggilanThirdAvailable($r)):
                    ?>
                        <a
                            class="btn small"
                            href="?page=pemanggilan&amp;lanjut=<?= (int) $r['id_permohonan'] ?>"
                        >Surat Ketiga (Opsional)</a><?php
                        else:
                        ?>
                        —<?php
                        endif;
                        ?>
                    </td><?php
                    elseif (empty($historyReference)):
                    ?>
                    <td><?php
                    require __DIR__ . '/pemanggilan_aksi_cabang.php';
                    ?>
                    </td><?php
                    endif;
                    ?>
                </tr>
                <?php
                endforeach;
                if (!$rows):
                ?>
                <tr>
                    <td colspan="<?= er() || !empty($historyReference) ? 8 : 9 ?>">Belum ada
                        pemanggilan.</td>
                </tr><?php
                endif;
                ?>
            </tbody>
        </table>
    </div>
</section>
