<?php
if ($pageCount > 1):
?>
<nav
    class="pagination"
    aria-label="Halaman data surat"
><?php
if ($_GET['page_no'] > 1):
?>
    <a
        class="btn"
        href="?<?= h(http_build_query(array_merge($_GET, ['page_no' => $_GET['page_no'] - 1]))) ?>"
    >Sebelumnya</a><?php
    endif;
    ?>
    <span>Halaman <?= (int) $_GET['page_no'] ?> dari <?= (int) $pageCount ?></span><?php
    if ($_GET['page_no'] < $pageCount):
    ?>
    <a
        class="btn"
        href="?<?= h(http_build_query(array_merge($_GET, ['page_no' => $_GET['page_no'] + 1]))) ?>"
    >Berikutnya</a><?php
    endif;
    ?>
</nav><?php
endif;
