<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit();
}
require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/pemanggilan.php';
try {
    echo panggilanReminders() . " reminder dicatat dalam kotak email simulasi.\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
