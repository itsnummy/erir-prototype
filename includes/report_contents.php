<?php

$reportPoints = [];
$reportArticles = [];
$reportIds = array_values(
    array_unique(array_filter(array_map('intval', array_column($rows, 'id_surat')))),
);
if ($reportIds) {
    $placeholders = implode(',', array_fill(0, count($reportIds), '?'));
    foreach (
        all(
            "SELECT id_surat,isi_pelanggaran FROM detail_pelanggaran WHERE "
                . "id_surat IN ($placeholders) ORDER BY id_surat,urutan_poin",
            $reportIds,
        ) as $point
    ) {
        $reportPoints[(int) $point['id_surat']][] = $point;
    }
    foreach (
        all(
            "SELECT x.id_surat,p.nomor_pasal,a.poin_ayat,a.isi_ayat FROM "
                . "surat_dasar_pasal x JOIN ayat_pasal a ON a.id_ayat=x.id_ayat JOIN "
                . "pasal_peraturan p ON p.id_pasal=a.id_pasal WHERE x.id_surat IN "
                . "($placeholders) ORDER BY x.id_surat,x.no_urut",
            $reportIds,
        ) as $article
    ) {
        $reportArticles[(int) $article['id_surat']][] = $article;
    }
}
