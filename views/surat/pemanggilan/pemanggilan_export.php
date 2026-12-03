<?php
require_once __DIR__ . '/../../../includes/pemanggilan.php';
if (
    ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' ||
    !hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))
) {
    http_response_code(400);
    exit('Permintaan rekap tidak valid.');
}
$selected = is_array($_POST['selected'] ?? null)
    ? array_map('strval', array_filter($_POST['selected'], 'is_scalar'))
    : [];
$columns = panggilanReportColumns();
if (er() && ($_POST['format'] ?? '') === 'print') {
    $requested = is_array($_POST['columns'] ?? null)
        ? array_filter($_POST['columns'], 'is_string')
        : [];
    $columns = array_intersect_key($columns, array_flip($requested));
}
$rows = panggilanReportExportRows(
    array_values(
        array_filter(
            er() ? panggilanReportRows() : panggilanReportTabRows(panggilanReportRows()),
            fn($r) => in_array((string) $r['id_permohonan'], $selected, true),
        ),
    ),
);
if (!$rows || !$columns) {
    http_response_code(400);
    exit('Pilih minimal satu baris dan satu kolom rekap.');
}
$format = $_POST['format'] ?? '';
if ($format === 'xlsx') {
    require_once __DIR__ . '/../../../includes/recap.php';
    require_once __DIR__ . '/../../../includes/recap_xlsx.php';
    header(('Content-Type: application/'
        . 'vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
    header('Content-Disposition: attachment; filename="laporan-pemanggilan.xlsx"');
    echo recapXlsx($rows, $columns, [], []);
    exit();
}
if ($format !== 'print') {
    http_response_code(400);
    exit('Format rekap tidak valid.');
}
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta
            name="viewport"
            content="width=device-width,initial-scale=1"
        >
        <title>Laporan Surat Pemanggilan</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                padding: 20px
            }

            table {
                border-collapse: collapse;
                width: 100%;
                font-size: 11px
            }

            th,
            td {
                border: 1px solid #999;
                padding: 8px;
                vertical-align: top;
                white-space: pre-wrap
            }

            @media print {
                button {
                    display: none
                }

                @page {
                    size: A4 landscape;
                    margin: 10mm
                }
            }
        </style>
    </head>
    <body><button onclick="window.print()">Cetak / Simpan PDF</button>
        <h2>Laporan Surat Pemanggilan</h2>
        <p><?= count($rows) ?> data terpilih</p>
        <table>
            <thead>
                <tr><?php
                foreach ($columns as $label):
                ?>
                    <th><?= h($label) ?></th><?php
                    endforeach;
                    ?>
                </tr>
            </thead>
            <tbody><?php
            foreach ($rows as $r):
            ?>
                <tr><?php
                foreach ($columns as $key => $label):
                ?>
                    <td><?= h($r[$key] ?? '') ?></td><?php
                    endforeach;
                    ?>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </body>
</html>
