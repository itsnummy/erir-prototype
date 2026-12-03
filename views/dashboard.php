<?php
if ($page === 'dashboard'):
?>
<section class="cards">
    <div class="stat">Total pengajuan <b><?= (int) $dashboardStats['total'] ?></b></div>
    <div class="stat">Belum diproses <b><?= (int) $dashboardStats['pending'] ?></b></div>
    <div class="stat">Menunggu hardcopy <b><?= (int) $dashboardStats['hardcopy'] ?></b></div>
    <div class="stat">Diterima <b><?= (int) $dashboardStats['received'] ?></b></div>
</section>
<section class="panel">
    <h3>Alur demonstrasi</h3>
    <p>Cabang mengajukan permohonan → ER/IR mencari tiket dan menyusun surat → menyimpan draf (belum
        bernomor) → Simpan & Kirim (nomor resmi dibuat) → Cabang mencetak → mengirim hardcopy →
        ER/IR mencatat penerimaan → riwayat dan laporan.</p>
    <p class="muted">Untuk menguji dua peran, masuk bergantian menggunakan akun demo yang berbeda.
        Email disimulasikan secara lokal dan tidak dikirim sungguhan.</p>
</section><?php
endif;
