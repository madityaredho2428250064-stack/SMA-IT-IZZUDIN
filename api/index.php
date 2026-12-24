<?php

/**
 * Entry point untuk Vercel Serverless Function (vercel-php).
 * Memastikan direktori sementara di /tmp tersedia karena filesystem Vercel bersifat read-only.
 */
$tmpDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

require __DIR__ . '/../public/index.php';
