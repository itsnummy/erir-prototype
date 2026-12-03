<span><?= h($r['hasil_kehadiran'] ?? 'Belum dikonfirmasi') ?></span>
<?php

if (empty($historyReference) && !er() && panggilanCanConfirm($r)):
?>
<a
    class="btn small"
    href="?page=laporan_pemanggilan&amp;tab=semua#konfirmasi-<?= (int) $r['id_permohonan'] ?>"
>Konfirmasi Kehadiran</a><?php

endif;
