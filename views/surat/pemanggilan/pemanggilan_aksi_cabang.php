<?php
if ($r['status_surat'] === 'Terbit'):
$deliveryFiles = panggilanDeliveryFiles($r);
?>
<a
    class="btn small"
    href="?page=pemanggilan_print&amp;id=<?= (int) $r['id_permohonan'] ?>"
    target="_blank"
    rel="noopener"
>Surat</a>
<?php
if (empty($r['cetak_dikonfirmasi_at'])):
?>
<form
    method="post"
    onsubmit="return confirm('Surat sudah dicetak?');"
><input
        type="hidden"
        name="csrf"
        value="<?= csrf() ?>"
    ><input
        type="hidden"
        name="id_permohonan"
        value="<?= (int) $r['id_permohonan'] ?>"
    ><button
        name="action"
        value="panggilan_confirm_print"
    >Konfirmasi Sudah Dicetak</button></form>
<?php
elseif (count($deliveryFiles) < 2):
?>
<small><?= $deliveryFiles ? 'Berkas unggahan belum lengkap.' : 'Scan dan bukti kirim belum diunggah.' ?></small>
<button
    type="button"
    class="btn small"
    data-delivery="<?= (int) $r['id_permohonan'] ?>"
    aria-haspopup="dialog"
    aria-controls="unggah-<?= (int) $r['id_permohonan'] ?>"
>Unggah Scan dan Bukti Kirim</button>
<?php
else:
?>
<small>Scan dan bukti kirim tersimpan.</small><?php
endif;
if (
    (int) $r['tingkat'] === 1 &&
    $r['hasil_kehadiran'] === 'Tidak Hadir' &&
    !panggilanSuccessor($r)
):
?>
<a
    class="btn"
    href="?page=pemanggilan&amp;lanjut=<?= (int) $r['id_permohonan'] ?>"
>Buat Panggilan Kedua</a><?php
    endif;
elseif ($r['status_permohonan'] === 'Diajukan'):
?>
<span>Menunggu verifikasi ER/IR</span>
<?php
else:
    echo h($r['status_permohonan']);
    if (!empty($r['catatan_validasi'])):
?>
<p><?= h($r['catatan_validasi']) ?></p><?php
    endif;
endif;
