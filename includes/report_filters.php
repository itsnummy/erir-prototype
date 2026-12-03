<?php
$isPanggilan = $reportModule === 'pemanggilan';
$reportPage = $isPanggilan ? 'laporan_pemanggilan' : (er() ? 'laporan' : 'riwayat');
$filterScope = canAccessEmployeeBranches() ? '' : ' WHERE kode_cabang=?';
$filterArgs = canAccessEmployeeBranches() ? [] : [me()['kode_cabang']];
$reportBranches = all(
    'SELECT * FROM cabang' .
        (canAccessEmployeeBranches() ? '' : ' WHERE kode_cabang=?') .
        ' ORDER BY nama_cabang',
    $filterArgs,
);
$filterEmployees = all(
    ('SELECT DISTINCT k.jabatan,k.kode_dept,d.nama_dept FROM karyawan k LEFT JOIN '
        . 'departemen d USING(kode_dept)') .
        (canAccessEmployeeBranches() ? '' : ' WHERE k.kode_cabang=?') .
        ' ORDER BY d.nama_dept,k.jabatan',
    $filterArgs,
);
$reportDepartments = er()
    ? all('SELECT kode_dept,nama_dept FROM departemen ORDER BY nama_dept')
    : array_values(array_column($filterEmployees, null, 'kode_dept'));
$reportPositions = array_values(
    array_unique(array_filter(array_column($filterEmployees, 'jabatan'))),
);
sort($reportPositions, SORT_NATURAL | SORT_FLAG_CASE);
$reportTypes = $isPanggilan
    ? array_map(
        fn($r) => ['value' => (string) $r['tingkat'], 'label' => 'Pemanggilan ' . $r['tingkat']],
        all(
            'SELECT DISTINCT tingkat FROM permohonan_pemanggilan' .
                $filterScope .
                ' ORDER BY tingkat',
            $filterArgs,
        ),
    )
    : array_map(
        fn($r) => [
            'value' => (string) $r['id_jenis_surat'],
            'label' => er() ? $r['jenis_surat'] : $r['nama_ket'],
        ],
        $types,
    );
$reportStatuses = $isPanggilan
    ? ['Menunggu verifikasi', 'Dalam proses', 'Hadir', 'Tidak Hadir', 'Konfirmasi terlambat']
    : ['Belum Diproses', 'Diproses', 'Pengajuan TTD', 'Diterima', 'Dibatalkan'];
$typeKey = $isPanggilan ? 'tingkat' : 'jenis';
?>
<section class="panel">
    <h3>Filter Laporan Surat</h3>
    <form
        method="get"
        class="filters <?= er() ? 'erir-report-filters' : 'branch-report-filters' ?>"
    ><input
            type="hidden"
            name="page"
            value="<?= h($reportPage) ?>"
        >
        <?php
        if (!er()):
        ?>
        <input
            type="hidden"
            name="tab"
            value="<?= h($isPanggilan ? panggilanReportTab() : erirRequestTab()) ?>"
        ><?php
        endif;
        ?>
        <label>Nama / NIK Karyawan<input
                name="keyword"
                value="<?= h($_GET['keyword'] ?? '') ?>"
                placeholder="Nama, NIK karyawan, atau nomor tiket"
            ></label>
        <label>Cabang<select name="cabang">
                <option value="">Semua</option><?php
                foreach ($reportBranches as $branch):
                ?>
                <option
                    value="<?= h($branch['kode_cabang']) ?>"
                    <?= ($_GET['cabang'] ?? '') === $branch['kode_cabang'] ? 'selected' : '' ?>
                ><?= h($branch['nama_cabang']) ?></option><?php
                endforeach;
                ?>
            </select></label>
        <label>Departemen<select name="departemen">
                <option value="">Semua</option><?php
                foreach ($reportDepartments as $dept):
                    if (empty($dept['kode_dept'])) {
                        continue;
                    }
                ?>
                <option
                    value="<?= h($dept['kode_dept']) ?>"
                    <?= ($_GET['departemen'] ?? '') === $dept['kode_dept'] ? 'selected' : '' ?>
                ><?= h($dept['nama_dept']) ?></option><?php
                endforeach;
                ?>
            </select></label>
        <label>Jenis Surat<select name="<?= h($typeKey) ?>">
                <option value="">Semua</option><?php
                foreach ($reportTypes as $type):
                ?>
                <option
                    value="<?= h($type['value']) ?>"
                    <?= ($_GET[$typeKey] ?? '') === $type['value'] ? 'selected' : '' ?>
                ><?= h($type['label']) ?></option><?php
                endforeach;
                ?>
            </select></label>
        <label><?= $isPanggilan ? 'Status' : 'Status Proses' ?><select name="status">
                <option value="">Semua</option><?php
                foreach ($reportStatuses as $status):
                ?>
                <option <?= ($_GET['status'] ?? '') === $status ? 'selected' : '' ?>>
                    <?= h($status) ?></option><?php
                    endforeach;
                    ?>
            </select></label>
        <?php
        if (!$isPanggilan && er()):
        ?>
        <input
            type="hidden"
            name="status_berlaku"
            value="<?= h($_GET['status_berlaku'] ?? '') ?>"
        ><?php
        endif;
        require __DIR__ . '/report_period_filters.php';
        if (!er()):
        ?>
        <label>Jabatan<select name="jabatan">
                <option value="">Semua</option><?php
                foreach ($reportPositions as $position):
                ?>
                <option
                    value="<?= h($position) ?>"
                    <?= ($_GET['jabatan'] ?? '') === $position ? 'selected' : '' ?>
                ><?= h($position) ?></option><?php
                endforeach;
                ?>
            </select></label>
        <?php
        if (!$isPanggilan):
        ?>
        <label>Status Berlaku<select name="status_berlaku">
                <option value="">Semua</option>
                <option
                    value="aktif"
                    <?= ($_GET['status_berlaku'] ?? '') === 'aktif' ? 'selected' : '' ?>
                >Aktif</option>
                <option
                    value="tidak_aktif"
                    <?= ($_GET['status_berlaku'] ?? '') === 'tidak_aktif' ? 'selected' : '' ?>
                >Tidak Aktif</option>
            </select></label><?php
                endif;
            endif;
            ?>
        <div class="actions"><button
                name="tampilkan"
                value="1"
            >Tampilkan Data</button><a
                class="btn"
                href="?page=<?= h($reportPage) ?>"
            >Reset</a></div>
    </form>
</section>
