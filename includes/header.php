<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta
            name="viewport"
            content="width=device-width,initial-scale=1"
        >
        <title>HRIS-HR2 | <?= h(ucfirst($page)) ?></title>
        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&amp;icon_names=campaign,dashboard,edit_document,fact_check,logout,menu_book,print,settings,summarize&amp;display=block"
        >
        <link
            rel="stylesheet"
            href="assets/style.css?v=<?= filemtime(__DIR__ . '/../assets/style.css') ?>"
        >
    </head>
    <body>
        <aside>
            <div class="brand">
                <b>HRIS-HR2</b>
                <small>ER IR INTEGRATED SYSTEM</small>
            </div>

            <div class="identity">
                <?= h(me()['nama']) ?> <small><?= h(me()['role']) ?>
                    <?= h(me()['kode_cabang']) ?></small>
            </div>

            <nav class="sidebar-menu">
                <?php
                
                if (DASHBOARD_ENABLED):
                ?>
                <a
                    href="?page=dashboard"
                    class="<?= $page === 'dashboard' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >dashboard</span>
                    <span>Dashboard</span>
                </a>
                <?php
                
                endif;
                ?>

                <?php
                
                if (!er()):
                ?>
                <a
                    href="?page=permohonan"
                    class="<?= $page === 'permohonan' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >edit_document</span>
                    <span>Form Permohonan ST/SP</span>
                </a>
                <a
                    href="?page=riwayat"
                    class="<?= $page === 'riwayat' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >print</span>
                    <span>Cetak dan Riwayat ST/SP</span>
                </a>
                <?php
                
                else:
                ?>
                <a
                    href="?page=surat"
                    class="<?= $page === 'surat' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >fact_check</span>
                    <span>Daftar Permohonan ST/SP</span>
                </a>
                <a
                    href="?page=laporan"
                    class="<?= $page === 'laporan' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >summarize</span>
                    <span>Laporan Surat Teguran dan Peringatan</span>
                </a>
                <?php
                
                endif;
                ?>

                <a
                    href="?page=pemanggilan"
                    class="<?= $page === 'pemanggilan' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >campaign</span>
                    <span><?= er() ? 'Daftar Permohonan Pemanggilan' : 'Form Permohonan Pemanggilan' ?></span>
                </a>
                <a
                    href="?page=laporan_pemanggilan"
                    class="<?= $page === 'laporan_pemanggilan' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    ><?= er() ? 'summarize' : 'print' ?></span>
                    <span><?= er() ? 'Laporan Surat Pemanggilan' : 'Cetak dan Riwayat Pemanggilan' ?></span>
                </a>

                <?php
                
                if (er()):
                ?>
                <a
                    href="?page=peraturan"
                    class="<?= $page === 'peraturan' ? 'on' : '' ?>"
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >menu_book</span>
                    <span>Kelola Dokumen Peraturan</span>
                </a>
                <a
                    href="?page=config"
                    class="<?= $page === 'config' ? 'on' : '' ?>"
                    <?= $page === 'config' ? 'aria-current="page"' : '' ?>
                >
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >settings</span>
                    <span>Pengaturan & Notifikasi</span>
                </a>
                <?php
                
                endif;
                ?>

                <a href="?page=logout">
                    <span
                        class="material-symbols-outlined"
                        aria-hidden="true"
                    >logout</span>
                    <span>Keluar</span>
                </a>
            </nav>

            <p class="aside-note">Prototipe • data dummy • Email simulasi</p>
        </aside>

        <main>
            <div class="top">
                <h2><?=
                h(
                    [
                        'laporan_pemanggilan' => er()
                            ? 'Laporan Surat Pemanggilan'
                            : 'Cetak dan Riwayat Pemanggilan',
                        'pemanggilan' => er() ? 'Surat Pemanggilan' : 'Permohonan Pemanggilan',
                        'dashboard' => 'Dashboard',
                        'permohonan' => 'Permohonan SP',
                        'surat' => 'Surat Teguran dan Peringatan',
                        'cetak' => 'Cetak SP',
                        'riwayat' => 'Riwayat Pembinaan',
                        'laporan' => 'Laporan Surat Teguran dan Peringatan',
                        'config' => 'Pengaturan & Notifikasi',
                        'peraturan' => 'Kelola Dokumen Peraturan',
                        'riwayat' => 'Cetak dan Riwayat Pembinaan',
                    ][$page] ?? 'Sistem HRIS-HR2',
                )
                ?></h2>
                <span><?= h(date('d/m/Y')) ?></span>
            </div>

            <?php
            
            if (!empty($_SESSION['flash'])):
            ?>
            <div class="notice"><?= h($_SESSION['flash']) ?></div>
            <?php
            
            unset($_SESSION['flash']);
            ?>
            <?php
            
            endif;
