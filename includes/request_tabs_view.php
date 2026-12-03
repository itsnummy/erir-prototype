<nav
    class="request-tabs"
    aria-label="Filter cepat status proses"
>
    <?php
    
    $requestTabLabels = ['perlu' => 'Perlu Tindakan', 'berjalan' => 'Berjalan'];
    if ($requestListPage === 'surat' && er()) {
        $requestTabLabels['diterima'] = 'Berkas Diterima';
    }
    $requestTabLabels += ['selesai' => 'Selesai', 'semua' => 'Semua'];
    foreach ($requestTabLabels as $tabKey => $tabLabel):
        $tabQuery = $_GET;
        unset(
            $tabQuery['page_no'],
            $tabQuery['halaman'],
            $tabQuery['id'],
            $tabQuery['detail'],
            $tabQuery['lanjut'],
        );
        $tabQuery['page'] = $requestListPage;
        $tabQuery['tab'] = $tabKey;
    ?>
    <a
        class="btn <?= $activeRequestTab === $tabKey ? 'active' : '' ?>"
        <?= $activeRequestTab === $tabKey ? 'aria-current="page"' : '' ?>
        href="?<?= h(http_build_query($tabQuery)) ?>"
    ><?= h($tabLabel) ?> (<?= (int) $requestTabCounts[$tabKey] ?>)</a>
    <?php
    
    endforeach;
    ?>
</nav>
