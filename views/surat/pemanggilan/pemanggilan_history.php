<?php

require_once __DIR__ . '/../../../includes/pemanggilan.php';
$identity = trim($_GET['nik_ktp'] ?? '');
$selected = one(
    'SELECT k.* FROM karyawan k WHERE k.nik_ktp=? AND ' . panggilanActiveEmployeeSql(),
    [$identity],
);
if (!$selected || !panggilanAccess($selected)) {
    http_response_code(404);
    exit('Karyawan tidak tersedia.');
}
$rows = panggilanRows($identity);
$historyReference = true;
require __DIR__ . '/pemanggilan_histori.php';
