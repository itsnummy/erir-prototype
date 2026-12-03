<?php

const WARNING_REPORT_EXPIRY_DAYS = 14;

function warningReportValidityOptions(): array
{
    return [
        'belum_berlaku' => 'Belum berlaku',
        'berlaku' => 'Berlaku',
        'segera_berakhir' => 'Segera berakhir',
        'berakhir' => 'Berakhir',
        'dibatalkan' => 'Dibatalkan',
        'belum_terbit' => 'Belum terbit',
    ];
}

function warningReportValidity(array $letter, ?string $today = null): string
{
    $today = $today ?? date('Y-m-d');
    if (
        ($letter['status_surat'] ?? '') === 'Dibatalkan' ||
        ($letter['status_tiket'] ?? '') === 'Dibatalkan'
    ) {
        return 'dibatalkan';
    }
    if (
        empty($letter['id_surat']) ||
        empty($letter['tgl_simpan_kirim']) ||
        !in_array($letter['status_surat'] ?? '', ['Terbit', 'Revisi'], true) ||
        empty($letter['tgl_mulai']) ||
        empty($letter['tgl_selesai'])
    ) {
        return 'belum_terbit';
    }
    if ($letter['tgl_selesai'] < $today) {
        return 'berakhir';
    }
    if ($letter['tgl_mulai'] > $today) {
        return 'belum_berlaku';
    }
    $threshold = (new DateTimeImmutable($today))
        ->modify('+' . WARNING_REPORT_EXPIRY_DAYS . ' days')
        ->format('Y-m-d');
    return $letter['tgl_selesai'] <= $threshold ? 'segera_berakhir' : 'berlaku';
}

function warningReportValidityBadge(string $status): string
{
    $class = match ($status) {
        'belum_berlaku' => 'status-blue',
        'berlaku' => 'status-green',
        'segera_berakhir' => 'status-amber',
        default => 'status-gray',
    };
    return '<span class="pill ' .
        $class .
        '">' .
        h(warningReportValidityOptions()[$status]) .
        '</span>';
}

function warningReportValidityFilter(string $status, ?string $today = null): array
{
    $today = $today ?? date('Y-m-d');
    $threshold = (new DateTimeImmutable($today))
        ->modify('+' . WARNING_REPORT_EXPIRY_DAYS . ' days')
        ->format('Y-m-d');
    $sql = ("CASE
 WHEN s.status_surat='Dibatalkan' OR t.status_tiket="
        . "'Dibatalkan' THEN 'dibatalkan'
 WHEN s.id_surat IS NULL OR "
        . "t.tgl_simpan_kirim IS NULL OR s.status_surat IS NULL OR "
        . "s.status_surat NOT IN ('Terbit','Revisi') OR s.tgl_mulai IS "
        . "NULL OR s.tgl_selesai IS NULL THEN 'belum_terbit'
 WHEN "
        . "s.tgl_selesai<? THEN 'berakhir'
 WHEN s.tgl_mulai>? THEN "
        . "'belum_berlaku'
 WHEN s.tgl_selesai<=? THEN 'segera_berakhir'
 "
        . "ELSE 'berlaku' END");
    return ['(' . $sql . ')=?', [$today, $today, $threshold, $status]];
}
