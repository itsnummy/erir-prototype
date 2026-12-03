<?php
require_once __DIR__ . '/recap.php';
if (
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' ||
    !hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))
) {
    http_response_code(400);
    exit('Permintaan rekap tidak valid.');
}
$format = $_POST['format'] ?? '';
if (!in_array($format, ['xlsx', 'print'], true)) {
    http_response_code(400);
    exit('Format rekap tidak valid.');
}
[$rows, $columns] = recapSelection($rows, $_POST, er());
if ($format === 'xlsx') {
    $columns = recapColumns(er());
}
if (!$rows || !$columns) {
    http_response_code(400);
    exit('Pilih minimal satu baris data dan satu kolom rekap.');
}
require __DIR__ . '/report_contents.php';
if (($_POST['format'] ?? '') === 'xlsx') {
    require_once __DIR__ . '/recap_xlsx.php';
    $workbook = recapXlsx($rows, $columns, $reportPoints, $reportArticles);
    header(('Content-Type: application/'
        . 'vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
    header('Content-Disposition: attachment; filename="laporan-peringatan.xlsx"');
    header('Content-Length: ' . strlen($workbook));
    echo $workbook;
    exit();
}
if (($_POST['format'] ?? '') === 'print') {
    header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <title>Rekap Surat Teguran dan Peringatan</title>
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

            th {
                background: #e4f2fa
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
        <h2>Rekap Surat Teguran dan Peringatan</h2>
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
                    <td><?= h(recapValue($r, $key, $reportPoints, $reportArticles)) ?></td><?php
                    endforeach;
                    ?>
                </tr><?php
                endforeach;
                ?>
            </tbody>
        </table>
    </body>
</html><?php
    exit();
}
