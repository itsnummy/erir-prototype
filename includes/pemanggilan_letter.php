<?php

function panggilanLetterDate(?string $value): string
{
    if (!$value) {
        return '-';
    }
    $date = new DateTimeImmutable($value);
    $months = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember',
    ];
    return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
}

function panggilanLetterTitle(int $level): string
{
    return 'Surat Panggilan ' .
        match ($level) {
            1 => 'Pertama',
            2 => 'Kedua',
            3 => 'Ketiga',
            default => 'ke-' . $level,
        };
}
