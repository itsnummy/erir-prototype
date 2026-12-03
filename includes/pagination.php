<?php
if (
    !$record &&
    in_array($page, ['surat', 'riwayat', 'laporan'], true) &&
    ($page !== 'laporan' || ($_GET['tampilkan'] ?? '') === '1')
):
    $current = (int) $_GET['page_no'];
    $pageLink = fn(int $number) => '?' .
        http_build_query(array_merge($_GET, ['page_no' => $number]));
?>
<nav
    class="pagination"
    aria-label="Halaman hasil"
>
    <span><?= count($rows) ?> dari <?= $ticketTotal ?> data. Halaman <?= $current ?> dari
        <?= $pageCount ?>.</span>
    <?php
    if ($current > 1):
    ?>
    <a
        class="btn"
        href="<?= h($pageLink($current - 1)) ?>"
    >Sebelumnya</a><?php
    endif;
    if ($current < $pageCount):
    ?>
    <a
        class="btn"
        href="<?= h($pageLink($current + 1)) ?>"
    >Berikutnya</a><?php
    endif;
    if ($page === 'laporan'):
    ?>
    <small>Pilihan rekap berlaku untuk baris pada halaman ini.</small><?php
    endif;
    ?>
</nav>
<?php
endif;
