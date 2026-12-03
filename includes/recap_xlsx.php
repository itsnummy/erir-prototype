<?php

function xlsxXml(string $value): string
{
    $value =
        preg_replace(
            '/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u',
            '',
            $value,
        ) ?? '';
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function xlsxColumn(int $index): string
{
    $name = '';
    do {
        $name = chr(65 + ($index % 26)) . $name;
        $index = intdiv($index, 26) - 1;
    } while ($index >= 0);
    return $name;
}

function xlsxZip(array $files): string
{
    $body = '';
    $directory = '';
    $count = count($files);
    foreach ($files as $name => $content) {
        $offset = strlen($body);
        $size = strlen($content);
        $crc = crc32($content);
        $length = strlen($name);
        $body .=
            pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 33, $crc, $size, $size, $length, 0) .
            $name .
            $content;
        $directory .=
            pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0,
                0,
                0,
                33,
                $crc,
                $size,
                $size,
                $length,
                0,
                0,
                0,
                0,
                0,
                $offset,
            ) . $name;
    }
    return $body .
        $directory .
        pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($directory), strlen($body), 0);
}

function recapXlsx(array $rows, array $columns, array $points, array $articles): string
{
    $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
    $sheet =
        '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="' .
        $ns .
        ('"><sheetViews><sheetView workbookViewId="0"><pane ySplit="1" '
            . 'topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView>'
            . '</sheetViews><cols><col min="1" max="') .
        count($columns) .
        '" width="26" customWidth="1"/></cols><sheetData>';
    $cell = fn (string $ref, string $text, int $style) => '<c r="' .
        $ref .
        '" t="inlineStr" s="' .
        $style .
        '"><is><t xml:space="preserve">' .
        xlsxXml($text) .
        '</t></is></c>';
    $sheet .= '<row r="1">';
    foreach (array_values($columns) as $i => $label) {
        $sheet .= $cell(xlsxColumn($i) . '1', $label, 2);
    }
    $sheet .= '</row>';
    foreach ($rows as $i => $row) {
        $number = $i + 2;
        $style = ($row['status_surat'] ?? '') === 'Dibatalkan' || letterExpired($row) ? 1 : 0;
        $sheet .= '<row r="' . $number . '">';
        $column = 0;
        foreach ($columns as $key => $label) {
            $sheet .= $cell(
                xlsxColumn($column++) . $number,
                recapValue($row, $key, $points, $articles),
                $style,
            );
        }
        $sheet .= '</row>';
    }
    $sheet .=
        '</sheetData><autoFilter ref="A1:' .
        xlsxColumn(count($columns) - 1) .
        (count($rows) + 1) .
        '"/></worksheet>';
    $styles =
        '<?xml version="1.0" encoding="UTF-8"?><styleSheet xmlns="' .
        $ns .
        ('"><fonts count="3"><font><sz val="11"/><color rgb="FF183044"/><name '
            . 'val="Arial"/></font><font><sz val="11"/><color rgb="FFB91C1C"/><name '
            . 'val="Arial"/></font><font><b/><sz val="11"/><color rgb="FF183044"/><name '
            . 'val="Arial"/></font></fonts><fills count="2"><fill><patternFill '
            . 'patternType="none"/></fill><fill><patternFill patternType="gray125"/>'
            . '</fill></fills><borders count="1"><border><left/><right/><top/><bottom/>'
            . '<diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" '
            . 'fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="3">');
    foreach ([0, 1, 2] as $font) {
        $styles .=
            '<xf numFmtId="0" fontId="' .
            $font .
            ('" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1">'
                . '<alignment vertical="top" wrapText="1"/></xf>');
    }
    $styles .=
        ('</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" '
            . 'builtinId="0"/></cellStyles></styleSheet>');
    return xlsxZip([
        '[Content_Types].xml' =>
            ('<?xml version="1.0" encoding="UTF-8"?><Types '
                . 'xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" '
                . 'ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/><Override '
                . 'PartName="/xl/workbook.xml" '
                . ('ContentType="application/'
                    . 'vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override '
                    . 'PartName="/xl/worksheets/sheet1.xml" ContentType="application/'
                    . 'vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override '
                    . 'PartName="/xl/styles.xml" ContentType="application/'
                    . 'vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>')),
        '_rels/.rels' =>
            ('<?xml version="1.0" encoding="UTF-8"?><Relationships '
                . 'xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" '
                . ('Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/'
                    . 'officeDocument" Target="xl/workbook.xml"/></Relationships>')),
        'xl/workbook.xml' =>
            '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="' .
            $ns .
            ('" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/'
                . 'relationships"><sheets><sheet name="Laporan ERIR" sheetId="1" r:id="rId1"/>'
                . '</sheets></workbook>'),
        'xl/_rels/workbook.xml.rels' =>
            ('<?xml version="1.0" encoding="UTF-8"?><Relationships '
                . 'xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" '
                . ('Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/'
                    . 'worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type='
                    . '"http://schemas.openxmlformats.org/officeDocument/2006/relationships/'
                    . 'styles" Target="styles.xml"/></Relationships>')),
        'xl/styles.xml' => $styles,
        'xl/worksheets/sheet1.xml' => $sheet,
    ]);
}
