<?php
if (!isset($r, $employee)) {
    http_response_code(404);
    exit();
}
$level = (int) $r['tingkat'];
$schedule = $r['waktu_pemanggilan'] ?? '';
$day = $schedule ? explode(', ', panggilanHariTanggal($schedule), 2)[0] : '';
?>
<header>
    <h1><?= h(strtoupper(panggilanLetterTitle($level))) ?></h1>
    <p>Nomor: <?= h($r['no_surat']) ?></p>
</header>
<div class="panggilan-content">
    <div class="panggilan-recipient">
        <p>Kepada Yth.,<br>Sdr./Sdri. <?= h($r['nama']) ?><br><?= h($r['jabatan'] ?: '-') ?></p>
        <dl class="panggilan-fields">
            <div>
                <dt>NIK</dt>
                <dd><?= h($r['nik']) ?></dd>
            </div>
            <div>
                <dt>Alamat</dt>
                <dd><?= h(trim($employee['alamat'] ?? '') ?: '-') ?></dd>
            </div>
            <div>
                <dt>No. HP</dt>
                <dd><?= h(trim($employee['no_hp'] ?? '') ?: '-') ?></dd>
            </div>
        </dl>
    </div>
    <p>Dengan hormat,</p>
    <p>Sehubungan dengan ketidakhadiran Saudara/Saudari dalam melaksanakan pekerjaan, terhitung
        sejak tanggal <strong
            class="panggilan-absence-date"><?= h(panggilanLetterDate($r['tanggal_mangkir_mulai'] ?? null)) ?></strong>
        sampai dengan tanggal <strong
            class="panggilan-absence-date"><?=
                h(panggilanLetterDate($r['tanggal_mangkir_selesai'] ?? null))
            ?></strong>,
        tanpa keterangan secara tertulis kepada Perusahaan, kami meminta Saudara/Saudari untuk
        memberikan klarifikasi atas ketidakhadiran tersebut.</p>
    <?php
    if ($level === 1):
    ?>
    <p>Untuk itu, kami mengundang Saudara/Saudari untuk hadir dalam pertemuan klarifikasi yang akan
        dilaksanakan pada:</p>
    <?php
    else:
    ?>
    <p>Menindaklanjuti <?= h(panggilanLetterTitle($level - 1)) ?> nomor
        <?= h($previous['no_surat'] ?? '-') ?> yang belum Saudara/Saudari penuhi, melalui
        <?= h(panggilanLetterTitle($level)) ?> ini kami kembali mengundang Saudara/Saudari untuk
        hadir dalam pertemuan klarifikasi yang akan dilaksanakan pada:</p>
    <?php
    endif;
    ?>
    <dl class="panggilan-fields panggilan-schedule">
        <div>
            <dt>Hari / tanggal</dt>
            <dd><?= h($day . ($day ? ', ' : '') . panggilanLetterDate($schedule)) ?></dd>
        </div>
        <div>
            <dt>Waktu</dt>
            <dd><?= h($schedule ? date('H:i', strtotime($schedule)) : '-') ?></dd>
        </div>
        <div>
            <dt>Tempat</dt>
            <dd><?= h($r['tempat_pemanggilan']) ?></dd>
        </div>
    </dl>
    <?php
    if ($level === 1):
    ?>
    <p>Tujuan pertemuan ini adalah memberikan kesempatan kepada Saudara/Saudari untuk menjelaskan
        alasan ketidakhadiran dan mendiskusikan tindak lanjut sesuai kebijakan Perusahaan. Harap
        hadir tepat waktu dan membawa dokumen pendukung apabila ada.</p>
    <?php
    else:
    ?>
    <p>Pertemuan ini memberikan kesempatan kembali kepada Saudara/Saudari untuk menjelaskan alasan
        ketidakhadiran dan mendiskusikan tindak lanjut sesuai kebijakan Perusahaan. Harap hadir
        tepat waktu dan membawa dokumen pendukung apabila ada.</p>
    <?php
    endif;
    ?>
    <p>Demikian surat panggilan ini kami sampaikan. Atas perhatian dan kerja sama Saudara/Saudari,
        kami ucapkan terima kasih.</p>
    <div class="panggilan-signature">
        <p><?= h($r['nama_cabang']) ?>,
            <?= h(panggilanLetterDate($r['tanggal_surat'] ?? ($r['tgl_terbit'] ?? date('Y-m-d')))) ?><br>Hormat
            kami,<br><?= h($r['jabatan_penandatangan']) ?></p>
        <p class="panggilan-signer"><?= h($r['nama_penandatangan']) ?></p>
    </div>
    <?php
    if (trim($r['cc_kepada'] ?? '') !== ''):
    ?>
    <p class="panggilan-cc">Cc: <?= h($r['cc_kepada']) ?></p><?php
    endif;
    ?>
</div>
