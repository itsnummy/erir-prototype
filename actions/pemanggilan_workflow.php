<?php

function panggilanWorkflowAction(string $action, array &$uploaded): void
{
    $id = (int) ($_POST['id_permohonan'] ?? 0);
    $r = one('SELECT * FROM permohonan_pemanggilan WHERE id_permohonan=? FOR UPDATE', [$id]);
    if (!$r || !panggilanAccess($r)) {
        throw new RuntimeException('Permohonan di luar cakupan akses.');
    }
    if ($action === 'panggilan_ho') {
        if (!er() || !panggilanDelivered($r) || $r['ho_diterima_at']) {
            throw new RuntimeException('Penerimaan berkas tidak tersedia.');
        }
        q('UPDATE permohonan_pemanggilan SET ho_diterima_at=NOW() WHERE id_permohonan=?', [$id]);
        panggilanEvent($id, 'HO_DITERIMA', 'Berkas fisik diterima ER/IR.');
        panggilanNotify(
            $r,
            'Berkas diterima HO',
            'ER/IR menerima salinan surat bertanda tangan dan bukti kirim.',
        );
        return;
    }
    if (er()) {
        throw new RuntimeException('Pelaksanaan dan kehadiran dicatat pemohon/cabang.');
    }
    if ($r['status_permohonan'] !== 'Disetujui') {
        throw new RuntimeException('Surat belum terbit.');
    }
    if ($action === 'panggilan_confirm_print') {
        if (!empty($r['cetak_dikonfirmasi_at'])) {
            throw new RuntimeException('Cetak sudah dikonfirmasi.');
        }
        if ($r['tanggal_kirim'] > date('Y-m-d')) {
            throw new RuntimeException('Konfirmasi dibuka pada tanggal kirim surat.');
        }
        q(('UPDATE permohonan_pemanggilan SET cetak_dikonfirmasi_at=NOW() '
            . 'WHERE id_permohonan=?'), [
            $id,
        ]);
        panggilanEvent($id, 'KONFIRMASI_CETAK', 'Pemohon mengonfirmasi surat sudah dicetak.');
        panggilanNotify(
            $r,
            'Cetak dikonfirmasi',
            ('Lanjutkan penandatanganan dan unggah scan surat bertanda tangan '
                . 'beserta bukti kirim.'),
        );
        return;
    }
    if ($action === 'panggilan_confirm_delivery') {
        $deliveryFiles = panggilanDeliveryFiles($r);
        if (empty($r['cetak_dikonfirmasi_at']) || count($deliveryFiles) === 2) {
            throw new RuntimeException('Konfirmasi cetak diperlukan atau bukti sudah tersimpan.');
        }
        panggilanUpload($id, 'scan_ttd', 'Scan surat bertanda tangan', $uploaded,
            !isset($deliveryFiles['Scan surat bertanda tangan']));
        panggilanUpload($id, 'bukti_kirim', 'Bukti kirim pos', $uploaded,
            !isset($deliveryFiles['Bukti kirim pos']));
        $uploadedAt = date('Y-m-d H:i:s');
        q(('UPDATE permohonan_pemanggilan SET pengiriman_dikonfirmasi_at=? '
            . 'WHERE id_permohonan=?'), [
            $uploadedAt,
            $id,
        ]);
        panggilanEvent(
            $id,
            'BUKTI_PENGIRIMAN',
            'Bukti kirim dan surat bertanda tangan sudah diunggah.',
        );
        $number =
            one('SELECT no_surat FROM surat_pemanggilan WHERE id_permohonan=?', [$id])[
                'no_surat'
            ] ?? 'Belum bernomor';
        $message =
            "Bukti kirim dan surat bertanda tangan sudah diunggah.\nNomor surat: " .
            $number .
            "\nCabang: " .
            $r['nama_cabang'] .
            "\nWaktu unggah: " .
            panggilanFormatTanggal($uploadedAt, true) .
            " WIB\nLihat Detail: index.php?page=laporan_pemanggilan&detail=" .
            $id .
            ("&tampilkan=1\nKirim fotokopi surat bertanda tangan beserta "
                . "bukti kirim ke HO paling lambat ") .
            panggilanDeadlines($r)['tenggat'] .
            ' (H+3 hari kalender).';
        panggilanNotify($r, 'Bukti Kirim dan Surat TTD Sudah Diunggah', $message);
        return;
    }
    if ($action === 'panggilan_attendance') {
        if (!empty($r['hasil_kehadiran'])) {
            throw new RuntimeException('Hasil kehadiran sudah tersimpan dan dikunci.');
        }
        if (!panggilanDelivered($r)) {
            throw new RuntimeException(
                'Unggah scan bertanda tangan dan bukti kirim terlebih dahulu.',
            );
        }
        $result = $_POST['hasil_kehadiran'] ?? '';
        if (!in_array($result, ['Hadir', 'Tidak Hadir'], true)) {
            throw new RuntimeException('Pilih Hadir atau Tidak Hadir.');
        }
        $attended = $result === 'Hadir' ? panggilanTimeInput('waktu_hadir') : null;
        if (
            $attended &&
            (substr($attended, 0, 10) !== substr($r['waktu_pemanggilan'], 0, 10) ||
                $attended > date('Y-m-d H:i:s'))
        ) {
            throw new RuntimeException(
                'Waktu hadir harus pada tanggal panggilan dan tidak di masa depan.',
            );
        }
        if ($result === 'Hadir') {
            panggilanUpload($id, 'bukti_hadir', 'Bukti kehadiran', $uploaded);
        }
        $note = trim($_POST['catatan_kehadiran'] ?? '');
        if (mb_strlen($note) > 2000) {
            throw new RuntimeException('Catatan maksimal 2000 karakter.');
        }
        q(
            ('UPDATE permohonan_pemanggilan SET '
                . 'hasil_kehadiran=?,waktu_hadir=?,selesai_at=NOW() WHERE id_permohonan=?'),
            [$result, $attended, $id],
        );
        panggilanEvent(
            $id,
            'KEHADIRAN',
            json_encode(
                [
                    'hasil' => $result,
                    'waktu_hadir' => $attended,
                    'tanggal_panggilan' => substr($r['waktu_pemanggilan'], 0, 10),
                    'waktu_konfirmasi' => date('Y-m-d H:i:s'),
                    'terlambat' => date('Y-m-d') > substr($r['waktu_pemanggilan'], 0, 10),
                    'catatan' => $note,
                ],
                JSON_UNESCAPED_UNICODE,
            ),
        );
        panggilanNotify(
            $r,
            'Hasil kehadiran: ' . $result,
            $result .
                ($result === 'Tidak Hadir' && $r['tingkat'] == 1
                    ? '. Pemohon dapat membuat surat kedua tanpa verifikasi ER/IR.'
                    : ($result === 'Tidak Hadir' && $r['tingkat'] == 2
                        ? '. ER/IR dapat membuat surat ketiga secara opsional melalui histori.'
                        : '. Proses kehadiran selesai.')),
        );
        return;
    }
    if ($action === 'panggilan_contact') {
        $note = trim($_POST['catatan_koordinasi'] ?? '');
        if (!$note) {
            throw new RuntimeException('Catatan wajib diisi.');
        }
        panggilanEvent($id, 'KOORDINASI', $note);
        panggilanNotify($r, 'Koordinasi pemanggilan', $note);
        return;
    }
    throw new RuntimeException('Tindakan tidak tersedia.');
}
