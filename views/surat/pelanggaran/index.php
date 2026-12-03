<?php

// Halaman utama menu surat: daftar tiket atau detail tiket terpilih.
if ($record) {
    require __DIR__ . '/detail.php';
} else {
    require __DIR__ . '/daftar.php';
}
