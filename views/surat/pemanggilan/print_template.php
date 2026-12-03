<?php
if (!isset($r, $employee)) {
    http_response_code(404);
    exit();
}
$level = (int) $r['tingkat'];
$roman = [1 => 'I', 2 => 'II', 3 => 'III'][$level] ?? (string) $level;
$first =
    $level === 3 && !empty($previous['id_permohonan_sebelumnya'])
        ? panggilanRecord($previous['id_permohonan_sebelumnya'])
        : null;
$address =
    (int) ($r['versi_alur'] ?? 1) >= 2 ? $r['alamat_surat'] ?? '' : $employee['alamat'] ?? '';
$send = $r['tanggal_kirim'] ?: $r['tanggal_surat'] ?? ($r['tgl_terbit'] ?? null);
?>
<div class="panggilan-content">
    <p><strong>No:</strong> <?= h($r['no_surat']) ?></p>
    <div class="panggilan-recipient">
        <p><strong>Kepada yth.</strong><br><strong>Sdr/i.</strong> <?= h($r['nama']) ?> <strong>/
                NIK</strong>
            <?= h($r['nik']) ?><br><?= h($r['jabatan']) ?><br><?= nl2br(h($address ?: '-')) ?><br><strong>di
                tempat</strong></p>
    </div>
    <p>Perihal : <strong>Surat Panggilan <?= h($roman) ?></strong></p>
    <p>Dengan hormat,</p>
    <p>Sehubungan dengan ketidakhadiran Saudara/i untuk bekerja di tempat tugas yang ditetapkan
        sejak tanggal <strong><?= h(panggilanLetterDate($r['tanggal_mangkir_mulai'])) ?></strong>
        sampai dengan surat ini dikirimkan tanpa keterangan dan tanpa dilengkapi dengan bukti yang
        sah, <?php
        if ($level >= 2):
        ?>
        serta telah dikirim
        <strong><?= $level === 2 ? 'Surat Peringatan I' : 'Surat Panggilan' ?></strong> tanggal <?php
        if ($level === 3):
            echo h(panggilanLetterDate($first['tanggal_kirim'] ?? ($first['tanggal_surat'] ?? null)));
        ?>
        dan <strong>Surat Panggilan</strong> tanggal <?php
        endif;
        echo h(panggilanLetterDate($previous['tanggal_kirim'] ?? ($previous['tanggal_surat'] ?? null)));
        ?>, <?php
        endif;
        ?>
        maka dengan ini kami meminta Saudara/i hadir kerja paling lambat tanggal
        <strong><?= h(panggilanLetterDate($r['waktu_pemanggilan'])) ?></strong> serta memberikan
        penjelasan dan keterangan tertulis serta dilengkapi dengan bukti yang sah mengenai
        ketidakhadiran Saudara/i.</p>
    <?php
    if ($level === 1):
    ?>
    <p>Apabila Saudara/i tetap tidak memenuhi <strong>Surat Peringatan I</strong> ini, maka kami
        akan menerapkan tindakan selanjutnya sesuai dengan ketentuan yang berlaku.</p><?php
        else:
        ?>
    <p>Apabila Saudara/i tetap tidak memenuhi
        <strong><?= $level === 2 ? 'Surat Peringatan II' : 'Surat Panggilan' ?></strong> ini, maka
        sesuai ketentuan yang berlaku Saudara/i akan dikualifikasikan mengundurkan diri dari
        Perusahaan.</p><?php
        endif;
        ?>
    <p>Demikian untuk diketahui, atas perhatiannya kami ucapkan terima kasih.</p>
    <div class="panggilan-signature">
        <p><?= h($r['kota_surat'] ?: $r['nama_cabang']) ?>,
            <?= h(panggilanLetterDate($send)) ?><br>Hormat kami,</p>
        <p class="panggilan-signer">
            <?= h($r['nama_penandatangan']) ?><br><?= h($r['jabatan_penandatangan']) ?></p>
    </div>
    <p class="panggilan-cc">cc : HRD/ Dept. ERIR</p>
</div>
