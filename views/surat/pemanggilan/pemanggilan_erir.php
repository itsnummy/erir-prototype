<?php
if (!er()) {
    http_response_code(403);
    return;
}
require __DIR__ . '/pemanggilan_reminder_hrd.php';
require_once __DIR__ . '/../../../includes/request_tabs.php';
$activeRequestTab = erirRequestTab();
$keyword = trim($_GET['keyword'] ?? '');
$where = [];
$args = [];
if ($keyword !== '') {
    $where[] =
        ("(p.nama LIKE ? OR p.nik LIKE ? OR CONCAT('PG-',p.id_permohonan) "
            . "LIKE ? OR s.no_surat LIKE ?)");
    array_push($args, ...array_fill(0, 4, '%' . $keyword . '%'));
}
$baseFrom = (' FROM permohonan_pemanggilan p LEFT JOIN surat_pemanggilan s '
    . 'USING(id_permohonan)');
$scope = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$requestTabCounts = erirRequestCounts(
    all(
        'SELECT ' .
            erirSummonsTabSql() .
            ' work_tab,COUNT(*) total' .
            $baseFrom .
            $scope .
            ' GROUP BY work_tab',
        $args,
    ),
);
if ($activeRequestTab !== 'semua') {
    $where[] = '(' . erirSummonsTabSql() . ')=?';
    $args[] = $activeRequestTab;
}
$from = $baseFrom . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
$total = (int) one('SELECT COUNT(*) total' . $from, $args)['total'];
$pageCount = max(1, (int) ceil($total / 50));
$listPage = min($pageCount, max(1, (int) ($_GET['halaman'] ?? 1)));
$offset = ($listPage - 1) * 50;
$requests = all(
    'SELECT p.*,s.no_surat,s.status_surat,' .
        erirSummonsTabSql() .
        ' work_tab' .
        $from .
        ' ORDER BY p.created_at DESC,p.id_permohonan DESC LIMIT 50 OFFSET ' .
        $offset,
    $args,
);
?>
<link
    rel="stylesheet"
    href="assets/pemanggilan-list.css?v=<?= filemtime(__DIR__ . '/../../../assets/pemanggilan-list.css') ?>"
>
<section class="panel">
    <h3>Daftar Permohonan Surat Pemanggilan</h3>
    <form
        method="get"
        class="inline"
    ><input
            type="hidden"
            name="page"
            value="pemanggilan"
        ><input
            type="hidden"
            name="tab"
            value="<?= h($activeRequestTab) ?>"
        ><label>Nama / NIK Karyawan / No Tiket <input
                name="keyword"
                value="<?= h($keyword) ?>"
                placeholder="Nama, K0001, atau nomor tiket"
            ></label><button>Tampilkan Data</button><a
            class="btn"
            href="?page=pemanggilan"
        >Reset</a></form>
</section>
<section class="panel table-panel"><?php
$requestListPage = 'pemanggilan';
require __DIR__ . '/../../../includes/request_tabs_view.php';
?>
    <p class="muted">Pilih tab untuk melihat tindakan ER/IR, proses yang menunggu cabang, atau
        pemanggilan yang sudah lengkap.</p>
    <h3>Daftar Permohonan (<?= $total ?>)</h3>
    <div class="scroll">
        <table
            id="panggilan-inbox"
            class="summons-action-table"
        >
            <thead>
                <tr>
                    <th>Tiket</th>
                    <th>Tanggal Pengajuan</th>
                    <th>NIK</th>
                    <th>Nama Karyawan</th>
                    <th>Cabang</th>
                    <th>Panggilan</th>
                    <th>Nomor Surat</th>
                    <th>Jadwal Hadir</th>
                    <th>Status</th>
                    <th>Tindak Lanjut</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($requests as $r):
                ?>
                <tr class="<?= $r['work_tab'] === 'perlu' ? 'needs-action' : '' ?>">
                    <td>PG-<?= (int) $r['id_permohonan'] ?></td>
                    <td><?= h(panggilanFormatTanggal($r['created_at'], true)) ?></td>
                    <td><?= h($r['nik']) ?></td>
                    <td><?= h($r['nama']) ?></td>
                    <td><?= h($r['nama_cabang']) ?></td>
                    <td>Ke-<?= (int) $r['tingkat'] ?></td>
                    <td><?= panggilanNumber($r) ?></td>
                    <td><?= h(panggilanFormatTanggal($r['waktu_pemanggilan'])) ?></td>
                    <td><?php
                    echo panggilanStatusPill($r);
                    if ($r['status_permohonan'] === 'Ditolak'):
                    ?>
                        <small>Perlu perbaikan</small><?php
                        endif;
                        ?>
                    </td>
                    <td><?= h(panggilanTask($r)) ?></td>
                    <td class="panggilan-actions">
                        <a
                            class="btn small"
                            href="?<?=
                            h(
                                    http_build_query(
                                        array_merge($_GET, [
                                            'page' => 'pemanggilan',
                                            'tab' => $activeRequestTab,
                                            'detail' => $r['id_permohonan'],
                                        ]),
                                    ),
                                )
                            ?>"
                        ><?= $r['status_permohonan'] === 'Diajukan' ? 'Periksa permohonan' : 'Lihat detail' ?></a>
                        <?php
                        if (
                            $r['status_permohonan'] === 'Disetujui' &&
                            panggilanDelivered($r) &&
                            empty($r['ho_diterima_at'])
                        ):
                        ?>
                        <form
                            method="post"
                            onsubmit="return confirm('Berkas fisik pemanggilan sudah diterima ER/IR?');"
                        ><input
                                type="hidden"
                                name="csrf"
                                value="<?= csrf() ?>"
                            ><input
                                type="hidden"
                                name="id_permohonan"
                                value="<?= (int) $r['id_permohonan'] ?>"
                            ><button
                                class="primary"
                                name="action"
                                value="panggilan_ho"
                            >Konfirmasi Berkas Diterima</button></form><?php
                            endif;
                            if (panggilanThirdAvailable($r)):
                            ?>
                        <a
                            class="btn small"
                            href="?page=pemanggilan&amp;lanjut=<?= (int) $r['id_permohonan'] ?>"
                        >Surat Ketiga (Opsional)</a><?php
                        endif;
                        ?>
                    </td>
                </tr>
                <?php
                endforeach;
                if (!$requests):
                ?>
                <tr>
                    <td colspan="11">Tidak ada permohonan pada tab dan pencarian ini.</td>
                </tr><?php
                endif;
                ?>
            </tbody>
        </table>
    </div>
    <?php
    if ($pageCount > 1):
    ?>
    <nav
        class="pagination"
        aria-label="Halaman daftar permohonan"
    ><?php
    if ($listPage > 1):
    ?>
        <a
            class="btn"
            href="?<?=
            h(
                        http_build_query([
                            'page' => 'pemanggilan',
                            'keyword' => $keyword,
                            'tab' => $activeRequestTab,
                            'halaman' => $listPage - 1,
                        ]),
                    )
            ?>"
        >Sebelumnya</a><?php
        endif;
        ?>
        <span>Halaman <?= $listPage ?> dari <?= $pageCount ?></span><?php
        if ($listPage < $pageCount):
        ?>
        <a
            class="btn"
            href="?<?=
            h(
                        http_build_query([
                            'page' => 'pemanggilan',
                            'keyword' => $keyword,
                            'tab' => $activeRequestTab,
                            'halaman' => $listPage + 1,
                        ]),
                    )
            ?>"
        >Berikutnya</a><?php
        endif;
        ?>
    </nav><?php
    endif;
    ?>
</section>
