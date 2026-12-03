<?php

if ($action) {
    if (!hash_equals(csrf(), $_POST['csrf'] ?? '')) {
        die('CSRF tidak valid');
    }
    try {
        if (
            er() &&
            in_array(
                $action,
                ['save_letter', 'send_letter', 'mark_print', 'confirm_print', 'receive', 'cancel'],
                true,
            ) &&
            $page !== 'surat'
        ) {
            throw new Exception('Aksi surat hanya tersedia di menu Surat Teguran dan Peringatan.');
        }
        if (er() && $action === 'mark_print') {
            throw new Exception(
                'ER/IR menggunakan Pratinjau Surat. Pencetakan dilakukan oleh cabang.',
            );
        }
        if (
            in_array(
                $action,
                ['save_letter', 'send_letter', 'mark_print', 'confirm_print', 'cancel'],
                true,
            )
        ) {
            $storedLetter = one('SELECT tgl_selesai FROM surat_peringatan WHERE id_tiket=?', [
                (int) ($_POST['id_tiket'] ?? 0),
            ]);
            if ($storedLetter && letterExpired($storedLetter)) {
                throw new Exception(
                    'Masa berlaku surat telah berakhir. Surat hanya dapat dilihat sebagai detail.',
                );
            }
        }
        if ($action === 'request') {
            $nik = $_POST['nik_terlapor'] ?? '';
            $k = one('SELECT * FROM karyawan WHERE nik_ktp=?', [$nik]);
            if (!$k || !canSee($k)) {
                throw new Exception('Karyawan tidak ditemukan atau akses ditolak.');
            }
            $date = $_POST['tgl_kejadian'] ?? '';
            if (!$date || !trim($_POST['ket_pemohon'] ?? '')) {
                throw new Exception('Tanggal dan keterangan wajib diisi.');
            }
            db()->beginTransaction();
            // Requests for the same employee must check and insert one at a time.
            $k = one('SELECT * FROM karyawan WHERE nik_ktp=? FOR UPDATE', [$nik]);
            if (!$k || !canSee($k)) {
                throw new Exception('Karyawan tidak ditemukan atau akses ditolak.');
            }
            $pending = pendingEmployeeRequest($nik);
            if ($pending) {
                throw new Exception(pendingRequestMessage($pending));
            }
            $upload = null;
            if (!empty($_FILES['bukti']['name'])) {
                $f = $_FILES['bukti'];
                if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) {
                    throw new Exception('File maksimal 3 MB.');
                }
                $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                if (
                    !in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'], true) ||
                    !in_array(
                        mime_content_type($f['tmp_name']),
                        ['application/pdf', 'image/jpeg', 'image/png'],
                        true,
                    )
                ) {
                    throw new Exception('Hanya PDF/JPG/PNG diperbolehkan.');
                }
                $upload = bin2hex(random_bytes(12)) . '.' . $ext;
                if (!move_uploaded_file($f['tmp_name'], dirname(__DIR__) . '/uploads/' . $upload)) {
                    throw new Exception('Upload gagal.');
                }
            }
            q(
                ('INSERT INTO transaksi_permohonan(nik_terlapor,id_user_pemohon,jenis_usulan,'
                    . 'ket_pemohon,tgl_kejadian,bukti_pendukung) VALUES(?,?,?,?,?,?)'),
                [
                    $nik,
                    me()['id_user'],
                    (int) ($_POST['jenis_usulan'] ?? 1),
                    trim($_POST['ket_pemohon']),
                    $date,
                    $upload,
                ],
            );
            $id = (int) db()->lastInsertId();
            q(
                ('UPDATE transaksi_permohonan SET id_riwayat_nik=(SELECT id_riwayat_nik FROM '
                    . 'riwayat_nik_karyawan WHERE nik_ktp=? AND nik=? AND status_nik="Aktif" LIMIT '
                    . '1) WHERE id_tiket=?'),
                [$nik, $k['nik'], $id],
            );
            $code = 'TKT-' . date('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
            q('UPDATE transaksi_permohonan SET kode_tiket=? WHERE id_tiket=?', [$code, $id]);
            audit('PENGAJUAN', 'transaksi_permohonan', $id);
            mailSim(
                $id,
                'erir@example.local',
                'Pengajuan baru ' . $code,
                'Terdapat pengajuan baru untuk diproses.',
            );
            mailSim($id, me()['email'], 'Konfirmasi tiket ' . $code, 'Nomor tiket Anda: ' . $code);
            db()->commit();
            flash(
                'Pengajuan berhasil disimpan: ' .
                    $code .
                    '. Notifikasi tersimpan dalam kotak simulasi.',
            );
            redirect('index.php?page=permohonan');
        }
        if (in_array($action, ['save_letter', 'send_letter'], true)) {
            require __DIR__ . '/letter.php';
        }
        if ($action === 'mark_print') {
            if (me()['role'] === 'PIMPINAN') {
                throw new Exception('Pimpinan hanya dapat melihat riwayat pembinaan.');
            }
            $id = (int) $_POST['id_tiket'];
            $r = one(
                ('SELECT t.*,k.kode_cabang,s.status_surat,s.tgl_selesai FROM '
                    . 'transaksi_permohonan t JOIN karyawan k ON k.nik_ktp=t.nik_terlapor JOIN '
                    . 'surat_peringatan s ON s.id_tiket=t.id_tiket WHERE t.id_tiket=? AND '
                    . 's.status_surat IN ("Terbit","Revisi") AND t.tgl_simpan_kirim IS NOT NULL'),
                [$id],
            );
            if (!$r || !canSee($r)) {
                throw new Exception('Tidak berhak mencetak.');
            }
            if (!er()) {
                $r = array_merge($r, currentPrintState($id));
                if (!branchPrintAvailable($r)) {
                    throw new Exception('Pencetakan terkunci atau revisi belum dikirim ER/IR.');
                }
            }
            audit('BUKA_CETAK', 'transaksi_permohonan', $id);
            redirect('index.php?page=print&id=' . $id);
        }
        if ($action === 'confirm_print') {
            if (er() || me()['role'] === 'PIMPINAN') {
                throw new Exception('Konfirmasi hanya untuk pengguna cabang.');
            }
            $id = (int) ($_POST['id_tiket'] ?? 0);
            db()->beginTransaction();
            $r = one(
                ('SELECT t.*,k.kode_cabang,s.status_surat,s.tgl_selesai FROM '
                    . 'transaksi_permohonan t JOIN karyawan k ON k.nik_ktp=t.nik_terlapor JOIN '
                    . 'surat_peringatan s ON s.id_tiket=t.id_tiket WHERE t.id_tiket=? FOR UPDATE'),
                [$id],
            );
            if (
                !$r ||
                !canSee($r) ||
                !in_array($r['status_surat'], ['Terbit', 'Revisi'], true) ||
                !$r['tgl_simpan_kirim']
            ) {
                throw new Exception('Surat tidak tersedia untuk konfirmasi cetak.');
            }
            $r = array_merge($r, currentPrintState($id));
            if (!branchPrintAvailable($r)) {
                throw new Exception('Konfirmasi cetak terkunci atau revisi belum dikirim ER/IR.');
            }
            if (!$r['cetak_dibuka']) {
                throw new Exception('Buka Cetak SP terlebih dahulu.');
            }
            if (!$r['cetak_dikonfirmasi']) {
                q('UPDATE transaksi_permohonan SET tgl_cetak=NOW() WHERE id_tiket=?', [$id]);
                audit('KONFIRMASI_CETAK', 'transaksi_permohonan', $id, me()['nama']);
            }
            db()->commit();
            flash('Surat sudah dikonfirmasi dicetak.');
            redirect('index.php?page=riwayat');
        }
        if ($action === 'receive') {
            if (!er()) {
                throw new Exception('Hanya ER/IR.');
            }
            $id = (int) $_POST['id_tiket'];
            $updated = q(
                ("UPDATE transaksi_permohonan SET status_tiket='Diterima',tgl_terima=NOW() "
                    . "WHERE id_tiket=? AND status_tiket='Pengajuan TTD' AND tgl_simpan_kirim IS "
                    . "NOT NULL AND EXISTS (SELECT 1 FROM surat_peringatan s WHERE "
                    . "s.id_tiket=transaksi_permohonan.id_tiket AND s.status_surat IN "
                    . "('Terbit','Revisi'))"),
                [$id],
            );
            if ($updated->rowCount() !== 1) {
                throw new Exception('Surat tidak dalam keadaan menunggu penerimaan hardcopy.');
            }
            audit('TERIMA_HARDCOPY', 'transaksi_permohonan', $id);
            flash('Penerimaan hardcopy diperbarui.');
            redirect('index.php?page=surat&tab=diterima');
        }
        if ($action === 'cancel') {
            if (!er()) {
                throw new Exception('Hanya ER/IR.');
            }
            $id = (int) $_POST['id_tiket'];
            $r = one(
                ('SELECT id_surat FROM surat_peringatan WHERE id_tiket=? AND '
                    . 'status_surat<>"Dibatalkan"'),
                [$id],
            );
            if (!$r || !trim($_POST['alasan'] ?? '')) {
                throw new Exception('Surat/alasan pembatalan tidak valid.');
            }
            db()->beginTransaction();
            q(('INSERT INTO riwayat_pembatalan_surat(id_surat,alasan_batal,'
                . 'id_user) VALUES(?,?,?)'), [
                $r['id_surat'],
                trim($_POST['alasan']),
                me()['id_user'],
            ]);
            q("UPDATE surat_peringatan SET status_surat='Dibatalkan' WHERE id_surat=?", [
                $r['id_surat'],
            ]);
            q("UPDATE transaksi_permohonan SET status_tiket='Dibatalkan' WHERE id_tiket=?", [$id]);
            audit('BATAL', 'surat_peringatan', (int) $r['id_surat']);
            db()->commit();
            flash('Surat dibatalkan; nomornya tidak dipakai ulang.');
            redirect('index.php?page=surat');
        }
        if ($action === 'holiday_save' || $action === 'holiday_delete') {
            if (!er()) {
                throw new Exception('Hanya ER/IR yang dapat mengubah kalender libur.');
            }
            $value = trim($_POST['tanggal'] ?? '');
            $holiday = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
            if (!$holiday || $holiday->format('Y-m-d') !== $value) {
                throw new Exception('Tanggal libur tidak valid.');
            }
            if ($action === 'holiday_delete') {
                q('DELETE FROM kalender_libur WHERE tanggal=?', [$value]);
            } else {
                $note = trim($_POST['keterangan'] ?? '');
                if ($note === '' || mb_strlen($note) > 200) {
                    throw new Exception('Keterangan libur wajib diisi, maksimal 200 karakter.');
                }
                q(
                    ('INSERT INTO kalender_libur(tanggal,keterangan) VALUES(?,?) ON DUPLICATE KEY '
                        . 'UPDATE keterangan=VALUES(keterangan)'),
                    [$value, $note],
                );
            }
            audit($action, 'kalender_libur', 0, $value);
            flash('Kalender libur diperbarui. Tenggat dihitung ulang dari jadwal hadir.');
            redirect('index.php?page=config');
        }
        if ($action === 'config') {
            if (!er()) {
                throw new Exception('Hanya ER/IR.');
            }
            foreach (['deadline_hari_kerja', 'toleransi_hari_kerja'] as $key) {
                $n = max(0, min(365, (int) ($_POST[$key] ?? 0)));
                q('UPDATE konfigurasi_sistem SET nilai=? WHERE kunci=?', [$n, $key]);
            }
            flash('Konfigurasi diperbarui.');
            redirect('index.php?page=config');
        }

        if ($action === 'add_doc') {
            if (!er()) {
                throw new Exception('Hanya ER/IR.');
            }
            $id = trim($_POST['id_peraturan'] ?? '');
            $nama = trim($_POST['nama_peraturan'] ?? '');
            $awal = $_POST['berlaku_mulai'] ?? '';
            $akhir = $_POST['berlaku_selesai'] ?? '';
            if (!$id || !$nama || !$awal || !$akhir || $akhir < $awal) {
                throw new Exception('Dokumen dan periode harus diisi dengan benar.');
            }
            q(
                ('INSERT INTO dok_per(id_peraturan,nama_peraturan,berlaku_mulai,'
                    . 'berlaku_selesai) VALUES(?,?,?,?)'),
                [$id, $nama, $awal, $akhir],
            );
            audit('TAMBAH_DOKUMEN', 'dok_per', 0, $id);
            flash('Dokumen peraturan tersimpan.');
            redirect('index.php?page=peraturan');
        }
        if ($action === 'add_pasal') {
            if (!er()) {
                throw new Exception('Hanya ER/IR.');
            }
            $dok = $_POST['id_peraturan'] ?? '';
            $nomor = trim($_POST['nomor_pasal'] ?? '');
            $tentang = trim($_POST['tentang_pasal'] ?? '');
            if (
                !$dok ||
                !$nomor ||
                !$tentang ||
                !one('SELECT id_peraturan FROM dok_per WHERE id_peraturan=?', [$dok])
            ) {
                throw new Exception('Dokumen, nomor dan uraian pasal wajib benar.');
            }
            q(('INSERT INTO pasal_peraturan(id_peraturan,nomor_pasal,'
                . 'tentang_pasal) VALUES(?,?,?)'), [
                $dok,
                $nomor,
                $tentang,
            ]);
            audit('TAMBAH_PASAL', 'pasal_peraturan', (int) db()->lastInsertId());
            flash('Pasal ditambahkan.');
            redirect('index.php?page=peraturan');
        }
        if ($action === 'add_ayat') {
            if (!er()) {
                throw new Exception('Hanya ER/IR.');
            }
            $pasal = (int) ($_POST['id_pasal'] ?? 0);
            $poin = trim($_POST['poin_ayat'] ?? '');
            $isi = trim($_POST['isi_ayat'] ?? '');
            if (
                !$pasal ||
                !$poin ||
                !$isi ||
                !one('SELECT id_pasal FROM pasal_peraturan WHERE id_pasal=?', [$pasal])
            ) {
                throw new Exception('Pasal, nomor ayat dan isi ayat wajib benar.');
            }
            q('INSERT INTO ayat_pasal(id_pasal,poin_ayat,isi_ayat) VALUES(?,?,?)', [
                $pasal,
                $poin,
                $isi,
            ]);
            audit('TAMBAH_AYAT', 'ayat_pasal', (int) db()->lastInsertId());
            flash('Ayat ditambahkan.');
            redirect('index.php?page=peraturan');
        }
    } catch (Throwable $e) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        if (in_array($action, ['save_letter', 'send_letter'], true)) {
            $_SESSION['letter_input'] = [
                'ticket' => (int) ($_POST['id_tiket'] ?? 0),
                'values' => array_replace(
                    ['poin' => [], 'ayat' => []],
                    array_intersect_key(
                        $_POST,
                        array_flip([
                            'id_jenis_surat',
                            'tgl_terbit',
                            'bulan_surat',
                            'tgl_mulai',
                            'tgl_selesai',
                            'cc_kepada',
                            'alasan_revisi',
                            'poin',
                            'ayat',
                        ]),
                    ),
                ),
                'error' => $e->getMessage(),
                'field' => $e instanceof LetterValidationException ? $e->field : null,
            ];
        }
        flash('Gagal: ' . $e->getMessage());
        redirect('index.php?page=' . urlencode($page) . '&id=' . (int) ($_POST['id_tiket'] ?? 0));
    }
}
