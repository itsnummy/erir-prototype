<?php

class LetterValidationException extends RuntimeException
{
    public function __construct(string $message, public readonly string $field)
    {
        parent::__construct($message);
    }
}

function letterDate(string $field, string $label): string
{
    $value = (string) ($_POST[$field] ?? '');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        throw new LetterValidationException($label . ' tidak valid.', $field);
    }
    return $value;
}

function allocateLetterNumber(int $type, string $name, string $branch, int $month, int $year): array
{
    q(
        ('INSERT INTO sequence_nomor_surat(id_jenis_surat,tahun,nomor_terakhir) '
            . 'VALUES(?,?,0) ON DUPLICATE KEY UPDATE nomor_terakhir=nomor_terakhir'),
        [$type, $year],
    );
    $seq = one(
        ('SELECT nomor_terakhir FROM sequence_nomor_surat WHERE '
            . 'id_jenis_surat=? AND tahun=? FOR UPDATE'),
        [$type, $year],
    );
    $no = (int) $seq['nomor_terakhir'] + 1;
    q(('UPDATE sequence_nomor_surat SET nomor_terakhir=? WHERE '
        . 'id_jenis_surat=? AND tahun=?'), [
        $no,
        $type,
        $year,
    ]);
    return [$no, suratCode($no, $name, $branch, (string) $month, $year)];
}
