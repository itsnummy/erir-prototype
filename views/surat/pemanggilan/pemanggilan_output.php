<?php
require_once __DIR__ . '/../../../includes/pemanggilan.php';
$id = (int) ($_GET['id'] ?? 0);
if ($page === 'pemanggilan_file') {
    $r = one(
        ('SELECT p.kode_cabang,l.* FROM lampiran_pemanggilan l JOIN '
            . 'permohonan_pemanggilan p USING(id_permohonan) WHERE l.id_lampiran=?'),
        [$id],
    );
    if (!$r || !panggilanAccess($r)) {
        http_response_code(404);
        exit('Lampiran tidak tersedia.');
    }
    $path = dirname(__DIR__, 3) . '/storage/pemanggilan/' . basename($r['path_file']);
    if (!is_file($path)) {
        http_response_code(404);
        exit('Berkas tidak tersedia.');
    }
    header('Content-Type: ' . $r['mime_type']);
    header('X-Content-Type-Options: nosniff');
    header(
        'Content-Disposition: inline; filename="bukti.' . pathinfo($path, PATHINFO_EXTENSION) . '"',
    );
    readfile($path);
    exit();
}
$archive = ($_GET['arsip'] ?? '') === '1';
$draft = ($_GET['draft'] ?? '') === '1';
if ($draft) {
    $r = panggilanRecord($id);
    if (
        !$r ||
        !in_array($r['status_permohonan'], ['Diajukan', 'Ditolak', 'Dibatalkan'], true) ||
        !empty($r['no_surat'])
    ) {
        http_response_code(404);
        exit('Draf tidak tersedia.');
    }
    $r['no_surat'] = 'DRAF - belum diverifikasi';
} else {
    $r = one(
        ('SELECT p.*,s.no_surat,s.status_surat,s.tgl_terbit FROM '
            . 'permohonan_pemanggilan p JOIN surat_pemanggilan s USING(id_permohonan) '
            . 'WHERE p.id_permohonan=? AND ') .
            ($archive
                ? "s.status_surat='Dibatalkan'"
                : "s.status_surat='Terbit' AND p.status_permohonan='Disetujui'"),
        [$id],
    );
}
if (!$r || !panggilanAccess($r)) {
    http_response_code(404);
    exit('Surat tidak tersedia.');
}
$employee = one('SELECT alamat,no_hp FROM karyawan WHERE nik_ktp=?', [$r['nik_ktp']]) ?? [];
$previous = $r['id_permohonan_sebelumnya'] ? panggilanRecord($r['id_permohonan_sebelumnya']) : null;
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta
            name="viewport"
            content="width=device-width,initial-scale=1"
        >
        <title><?= h($r['no_surat']) ?></title>
        <link
            rel="stylesheet"
            href="assets/pemanggilan-letter.css"
        >
        <script
            src="assets/pemanggilan-letter.js"
            defer
        ></script>
    </head>
    <body class="paper">
        <div class="noprint">
            <?php
            if (er()):
            ?>
            <span>Pratinjau Surat<?= $draft ? ' (draf belum diverifikasi)' : '' ?></span>
            <?php
            elseif ($draft):
            ?>
            <span>Draf belum diterbitkan. Menunggu verifikasi ER/IR.</span>
            <?php
            elseif (!er() && !empty($r['cetak_dikonfirmasi_at'])):
            ?>
            <span>Surat sudah dikonfirmasi dicetak. Unggah bukti melalui Laporan Pemanggilan.</span>
            <?php
            else:
            ?>
            <button
                type="button"
                onclick="window.print()"
            >Cetak / Simpan PDF</button>
            <?php
            endif;
            ?>
            <?php
            $previewBack = $_GET;
            unset(
                $previewBack['id'],
                $previewBack['draft'],
                $previewBack['arsip'],
                $previewBack['from_report'],
            );
            $previewBack['page'] = er()
                ? (($_GET['from_report'] ?? '') === '1'
                    ? 'laporan_pemanggilan'
                    : 'pemanggilan')
                : 'laporan_pemanggilan';
            if (er()) {
                $previewBack['detail'] = $r['id_permohonan'];
            }
            ?>
            <a href="?<?= h(http_build_query($previewBack)) ?>">Kembali</a>
            <?php
            if (!$draft && !$archive && !er() && empty($r['cetak_dikonfirmasi_at'])):
            ?>
            <form
                method="post"
                action="?page=laporan_pemanggilan"
                onsubmit="return window.confirm('Pastikan surat sudah dicetak. Konfirmasi?');"
            ><input
                    type="hidden"
                    name="csrf"
                    value="<?= csrf() ?>"
                ><input
                    type="hidden"
                    name="id_permohonan"
                    value="<?= (int) $r['id_permohonan'] ?>"
                ><button
                    name="action"
                    value="panggilan_confirm_print"
                >Konfirmasi Sudah Dicetak</button></form>
            <?php
            endif;
            ?>
        </div>
        <div class="panggilan-preview">
            <article class="letter panggilan-letter">
                <div class="panggilan-sheet-content">
                    <?php
                    if ($archive):
                    ?>
                    <p class="panggilan-archive">ARSIP SURAT DIBATALKAN - TIDAK UNTUK DIKIRIM</p><?php
                    endif;
                    ?>
                    <?php
                    require __DIR__ . '/print_template.php';
                    ?>
                </div>
            </article>
        </div>
    </body>
</html>
