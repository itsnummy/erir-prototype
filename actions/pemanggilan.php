<?php

require_once __DIR__ . '/../includes/pemanggilan.php';
require_once __DIR__ . '/../includes/organisasi.php';
require_once __DIR__ . '/pemanggilan_workflow.php';
$uploaded = [];
$saved = false;
$id = 0;
try {
    if (!hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))) {
        throw new RuntimeException('CSRF tidak valid.');
    }
    if (er() && $page === 'laporan_pemanggilan') {
        throw new RuntimeException('Laporan hanya-baca. Gunakan menu Surat Pemanggilan.');
    }
    db()->beginTransaction();
    if (
        in_array(
            $action,
            [
                'panggilan_ho',
                'panggilan_confirm_print',
                'panggilan_confirm_delivery',
                'panggilan_attendance',
                'panggilan_contact',
            ],
            true,
        )
    ) {
        $id = (int) ($_POST['id_permohonan'] ?? 0);
        panggilanWorkflowAction($action, $uploaded);
    } elseif (in_array($action, ['panggilan_request', 'panggilan_resubmit'], true)) {
        $editing = null;
        $prev = null;
        if ($action === 'panggilan_resubmit') {
            if (er()) {
                throw new RuntimeException('Perbaikan dilakukan pemohon.');
            }
            $editing = one(
                'SELECT * FROM permohonan_pemanggilan WHERE id_permohonan=? FOR UPDATE',
                [(int) ($_POST['id_permohonan'] ?? 0)],
            );
            if (
                !$editing ||
                !panggilanAccess($editing) ||
                $editing['status_permohonan'] !== 'Ditolak' ||
                (int) $editing['tingkat'] !== 1
            ) {
                throw new RuntimeException('Perbaikan tidak tersedia.');
            }
        }
        if (!empty($_POST['id_permohonan_sebelumnya'])) {
            $prev = one('SELECT * FROM permohonan_pemanggilan WHERE id_permohonan=? FOR UPDATE', [
                (int) $_POST['id_permohonan_sebelumnya'],
            ]);
            if (!$prev || !panggilanAccess($prev)) {
                throw new RuntimeException('Surat asal di luar cakupan akses.');
            }
            if (er() ? (int) $prev['tingkat'] !== 2 : (int) $prev['tingkat'] !== 1) {
                throw new RuntimeException('Tingkat lanjutan tidak sesuai kewenangan.');
            }
            if (panggilanSuccessor($prev, true)) {
                throw new RuntimeException(
                    'Surat lanjutan sudah dibuat. Tidak dibuat surat duplikat.',
                );
            }
            if ($error = panggilanContinuationError($prev)) {
                throw new RuntimeException($error);
            }
        } elseif (er()) {
            throw new RuntimeException(
                'ER/IR hanya membuat surat ketiga dari histori panggilan kedua Tidak Hadir.',
            );
        }
        $level = $prev ? (int) $prev['tingkat'] + 1 : 1;
        if (isset($_POST['tingkat']) && (int) $_POST['tingkat'] !== $level) {
            throw new RuntimeException('Tingkat panggilan dikunci sistem.');
        }
        $identity = $prev['nik_ktp'] ?? ($editing['nik_ktp'] ?? ($_POST['nik_ktp'] ?? ''));
        $k = one(
            ('SELECT k.*,c.nama_cabang FROM karyawan k JOIN cabang c USING(kode_cabang) '
                . 'WHERE nik_ktp=? FOR UPDATE'),
            [$identity],
        );
        if (
            !$k ||
            !panggilanAccess($k) ||
            !one(
                'SELECT k.nik FROM karyawan k WHERE k.nik_ktp=? AND ' .
                    panggilanActiveEmployeeSql(),
                [$identity],
            )
        ) {
            throw new RuntimeException('Karyawan tidak aktif atau di luar cakupan akses.');
        }
        if (
            ($prev && $prev['nik'] !== $k['nik']) ||
            ($editing && $editing['nik'] !== $k['nik']) ||
            (isset($_POST['selected_nik']) && $_POST['selected_nik'] !== $k['nik'])
        ) {
            throw new RuntimeException('NIK berubah. Pilih kembali karyawan aktif.');
        }
        $send = panggilanDateInput('tanggal_kirim');
        if ($send < date('Y-m-d')) {
            throw new RuntimeException('Tanggal kirim tidak boleh sebelum hari pengajuan.');
        }
        $schedule =
            panggilanSchedule($send, $prev['kode_cabang'] ?? $k['kode_cabang']) . ' 00:00:00';
        if ($prev) {
            [$awal, $akhir] = [$prev['tanggal_mangkir_mulai'], $prev['tanggal_mangkir_selesai']];
            $values = $prev;
            foreach (['nama', 'jabatan', 'kode_cabang', 'nama_cabang'] as $key) {
                $k[$key] = $prev[$key];
            }
            $reason = $prev['alasan_pemanggilan'];
        } else {
            [$awal, $akhir] = panggilanTanggalMangkir(
                $_POST['tanggal_mangkir_mulai'] ?? '',
                $_POST['tanggal_mangkir_selesai'] ?? '',
            );
            if ($akhir > $send) {
                throw new RuntimeException(
                    'Periode ketidakhadiran tidak boleh melewati tanggal kirim surat.',
                );
            }
            $values = employeeOrganization($k);
            $reason = trim($_POST['alasan_pemanggilan'] ?? '');
            if (!$reason) {
                throw new RuntimeException('Keterangan permohonan wajib diisi.');
            }
        }
        $duplicate = one(
            ("SELECT id_permohonan FROM permohonan_pemanggilan WHERE nik_ktp=? AND nik=? "
                . "AND id_permohonan<>? AND (status_permohonan IN ('Diajukan','Ditolak') OR "
                . "(tingkat=? AND status_permohonan='Disetujui')) LIMIT 1"),
            [$identity, $k['nik'], $editing['id_permohonan'] ?? 0, $level],
        );
        if ($duplicate) {
            throw new RuntimeException(
                'Permohonan aktif atau surat tingkat ini sudah tersedia: PG-' .
                    $duplicate['id_permohonan'],
            );
        }
        $history = one(
            ("SELECT id_riwayat_nik FROM riwayat_nik_karyawan WHERE nik_ktp=? AND nik=? "
                . "AND status_nik='Aktif' LIMIT 1"),
            [$identity, $k['nik']],
        );
        $fields = [
            $awal,
            $akhir,
            $reason,
            $schedule,
            $values['tempat_pemanggilan'],
            $values['nama_penandatangan'],
            $values['jabatan_penandatangan'],
            $send,
            $send,
            $values['kota_surat'] ?? $k['nama_cabang'],
            $values['alamat_surat'] ?? $k['alamat'],
            $k['kode_cabang'] === 'HO' ? 5 : 6,
        ];
        if ($editing) {
            $id = (int) $editing['id_permohonan'];
            q(
                ("UPDATE permohonan_pemanggilan SET "
                    . ("tanggal_mangkir_mulai=?,tanggal_mangkir_selesai=?,alasan_pemanggilan=?,"
                        . "waktu_pemanggilan=?,tempat_pemanggilan=?,nama_penandatangan=?,"
                        . "jabatan_penandatangan=?,tanggal_kirim=?,tanggal_surat=?,kota_surat=?,"
                        . "alamat_surat=?,hari_kerja=?,versi_alur=2,status_permohonan='Diajukan',"
                        . "id_user_validator=NULL,tgl_validasi=NULL WHERE id_permohonan=?")),
                [...$fields, $id],
            );
        } else {
            q(
                ('INSERT INTO permohonan_pemanggilan(nik_ktp,nik,id_riwayat_nik,nama,jabatan,'
                    . 'kode_cabang,nama_cabang,id_user_pemohon,id_permohonan_sebelumnya,tingkat,'
                    . 'tanggal_mangkir_mulai,tanggal_mangkir_selesai,alasan_pemanggilan,'
                    . 'waktu_pemanggilan,tempat_pemanggilan,nama_penandatangan,'
                    . 'jabatan_penandatangan,tanggal_kirim,tanggal_surat,kota_surat,alamat_surat,'
                    . 'hari_kerja,versi_alur) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,2)'),
                [
                    $identity,
                    $k['nik'],
                    $history['id_riwayat_nik'] ?? null,
                    $k['nama'],
                    $k['jabatan'],
                    $k['kode_cabang'],
                    $k['nama_cabang'],
                    me()['id_user'],
                    $prev['id_permohonan'] ?? null,
                    $level,
                    ...$fields,
                ],
            );
            $id = (int) db()->lastInsertId();
        }
        $count = 0;
        if ($prev) {
            $count = q(
                ("INSERT INTO lampiran_pemanggilan(id_permohonan,nama_file_asli,path_file,"
                    . "mime_type,ukuran_file,jenis) SELECT ?,nama_file_asli,path_file,mime_type,"
                    . "ukuran_file,jenis FROM lampiran_pemanggilan WHERE id_permohonan=? AND jenis="
                    . "'Pendukung'"),
                [$id, $prev['id_permohonan']],
            )->rowCount();
        } elseif (!$editing) {
            $files = $_FILES['bukti'] ?? null;
            if (
                !$files ||
                !is_array($files['name']) ||
                count($files['name']) < 1 ||
                count($files['name']) > 5
            ) {
                throw new RuntimeException('Lampirkan 1–5 bukti pendukung.');
            }
            foreach ($files['name'] as $i => $name) {
                $_FILES['_evidence'] = [
                    'name' => $name,
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i],
                ];
                panggilanUpload($id, '_evidence', 'Pendukung', $uploaded);
                $count++;
            }
        } else {
            $count = (int) one(
                ("SELECT COUNT(*) total FROM lampiran_pemanggilan WHERE "
                    . "id_permohonan=? AND jenis='Pendukung'"),
                [$id],
            )['total'];
        }
        if (!$count) {
            throw new RuntimeException('Bukti pendukung belum tersedia.');
        }
        $r = one('SELECT * FROM permohonan_pemanggilan WHERE id_permohonan=?', [$id]);
        panggilanEvent(
            $id,
            $editing ? 'PERBAIKAN_DIKIRIM' : 'PENGAJUAN',
            'Panggilan ' . $level . ' disimpan; tanggal hadir dihitung dari tanggal kirim.',
        );
        if ($prev) {
            panggilanIssue($r);
        } else {
            panggilanNotify(
                $r,
                'Permohonan panggilan pertama',
                'Permohonan tersimpan dan menunggu verifikasi ER/IR.',
            );
        }
    } elseif ($action === 'panggilan_approve') {
        if (!er()) {
            throw new RuntimeException('Hanya ER/IR yang dapat memverifikasi.');
        }
        $id = (int) ($_POST['id_permohonan'] ?? 0);
        $r = one('SELECT * FROM permohonan_pemanggilan WHERE id_permohonan=? FOR UPDATE', [$id]);
        if (
            !$r ||
            $r['status_permohonan'] !== 'Diajukan' ||
            ((int) $r['tingkat'] !== 1 &&
                !((int) ($r['versi_alur'] ?? 1) === 1 && (int) $r['tingkat'] <= 3))
        ) {
            throw new RuntimeException(
                'Hanya panggilan pertama atau permohonan arsip lama yang menunggu verifikasi.',
            );
        }
        if (substr($r['waktu_pemanggilan'], 0, 10) <= date('Y-m-d')) {
            throw new RuntimeException(
                'Jadwal panggilan sudah tiba atau lewat. Permohonan tidak dapat diverifikasi.',
            );
        }
        $current = one('SELECT nik FROM karyawan WHERE nik_ktp=? FOR UPDATE', [$r['nik_ktp']]);
        if (!$current || $current['nik'] !== $r['nik']) {
            throw new RuntimeException('NIK pada permohonan tidak sesuai dengan identitas aktif.');
        }
        panggilanIssue($r);
    } else {
        throw new RuntimeException('Tindakan pemanggilan tidak tersedia.');
    }
    db()->commit();
    $saved = true;
    unset($_SESSION['panggilan_input']);
    flash('Proses pemanggilan berhasil disimpan.');
} catch (Throwable $e) {
    if (db()->inTransaction()) {
        db()->rollBack();
    }
    foreach ($uploaded as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
    $_SESSION['panggilan_input'] = array_intersect_key(
        $_POST,
        array_flip([
            'id_permohonan_sebelumnya',
            'nik_ktp',
            'selected_nik',
            'tingkat',
            'tanggal_kirim',
            'tanggal_mangkir_mulai',
            'tanggal_mangkir_selesai',
            'alasan_pemanggilan',
        ]),
    );
    flash('Gagal: ' . $e->getMessage());
}
if (!$saved && in_array($action, ['panggilan_request', 'panggilan_resubmit'], true)) {
    redirect(
        'index.php?page=pemanggilan' .
            (!empty($_POST['id_permohonan_sebelumnya'])
                ? '&lanjut=' . (int) $_POST['id_permohonan_sebelumnya']
                : ($action === 'panggilan_resubmit'
                    ? '&edit=' . (int) ($_POST['id_permohonan'] ?? 0)
                    : '')),
    );
}
if (!er()) {
    if ($saved && $action === 'panggilan_attendance') {
        $confirmed = panggilanRecord($id);
        if ($confirmed && (int) $confirmed['tingkat'] === 1 &&
            $confirmed['hasil_kehadiran'] === 'Tidak Hadir' && !panggilanSuccessor($confirmed)) {
            redirect('index.php?page=pemanggilan&lanjut=' . $id);
        }
    }
    redirect('index.php?page=laporan_pemanggilan&tab=semua');
}
redirect('index.php?page=pemanggilan' . ($id ? '&detail=' . $id : ''));
