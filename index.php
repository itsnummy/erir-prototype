<?php

session_start();
require __DIR__ . '/config.php';
$page = $_GET['page'] ?? 'dashboard';
$action = $_POST['action'] ?? '';
require __DIR__ . '/includes/login.php';
if ($page !== 'logout') {
    require_once __DIR__ . '/includes/pemanggilan.php';
    if (!panggilanSchemaReady()) {
        http_response_code(503);
        exit(
            ('Skema pemanggilan perlu diperbarui. Jalankan php '
                . 'scripts/migrate-pemanggilan-20261116.php dari folder aplikasi. Data lama '
                . 'tidak perlu diimpor ulang.')
        );
    }
}
if ($page === 'logout') {
    session_destroy();
    redirect('index.php');
}
if ($page === 'dashboard' && !DASHBOARD_ENABLED) {
    redirect(
        'index.php?page=' .
            (er() ? 'surat' : ((me()['role'] ?? '') === 'PIMPINAN' ? 'riwayat' : 'permohonan')),
    );
}
if (
    $action &&
    (($page === 'riwayat' && isset($_GET['id'])) ||
        ($page === 'laporan_pemanggilan' && isset($_GET['detail'])))
) {
    http_response_code(403);
    exit('Halaman detail hanya untuk melihat data.');
}
if (str_starts_with($action, 'panggilan_')) {
    require __DIR__ . '/actions/pemanggilan.php';
}
if (in_array($page, ['pemanggilan_print', 'pemanggilan_file'], true)) {
    require __DIR__ . '/views/surat/pemanggilan/pemanggilan_output.php';
    exit();
}
if ($page === 'pemanggilan_history') {
    require __DIR__ . '/views/surat/pemanggilan/pemanggilan_history.php';
    exit();
}
if ($page === 'pemanggilan_export') {
    require __DIR__ . '/views/surat/pemanggilan/pemanggilan_export.php';
    exit();
}
if (
    in_array($page, ['pemanggilan', 'laporan_pemanggilan'], true) &&
    isset($_GET['detail']) &&
    empty($_GET['lanjut'])
) {
    require_once __DIR__ . '/includes/pemanggilan.php';
    $detailRecord = panggilanRecord($_GET['detail']);
    if (!$detailRecord) {
        http_response_code(404);
        exit('Permohonan tidak ditemukan atau akses ditolak.');
    }
    if (!er() && $page !== 'laporan_pemanggilan') {
        redirect('index.php?page=laporan_pemanggilan');
    }
    $panggilanReadOnly = $page === 'laporan_pemanggilan';
}
if ($action) {
    require __DIR__ . '/actions/handle.php';
}
if ($page === 'employee_history') {
    require __DIR__ . '/views/employee_history.php';
    exit();
}
if ($page === 'api_ayat') {
    require __DIR__ . '/views/surat/pelanggaran/api_ayat.php';
    exit();
}
if ($page === 'laporan' && !er()) {
    http_response_code(403);
    die('Halaman khusus ER/IR.');
}
require __DIR__ . '/includes/data.php';
if ($page === 'export' && er()) {
    exit();
}
if ($page === 'print') {
    require __DIR__ . '/views/surat/pelanggaran/print.php';
    exit();
}
$routes = [
    'laporan_pemanggilan' => 'surat/pemanggilan/laporan_pemanggilan',
    'pemanggilan' => 'surat/pemanggilan/pemanggilan',
    'dashboard' => 'dashboard',
    'permohonan' => 'surat/pelanggaran/permohonan',
    'surat' => 'surat/pelanggaran/index',
    'riwayat' => 'surat/pelanggaran/daftar_riwayat',
    'laporan' => 'surat/pelanggaran/laporan',
    'peraturan' => 'peraturan',
    'config' => 'config',
];
if (!isset($routes[$page])) {
    http_response_code(404);
    die('Menu tidak ditemukan.');
}
if (er() && in_array($page, ['permohonan', 'riwayat'], true)) {
    http_response_code(403);
    die('Halaman khusus cabang.');
}
if (!er() && in_array($page, ['surat', 'laporan', 'peraturan', 'config'], true)) {
    http_response_code(403);
    die('Halaman khusus ER/IR.');
}
require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/' . $routes[$page] . '.php';
require __DIR__ . '/includes/footer.php';
