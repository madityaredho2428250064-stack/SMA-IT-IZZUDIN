<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/**
 * Siapkan direktori writable di /tmp karena filesystem Vercel Serverless bersifat read-only.
 */
$tmpStoragePath = '/tmp/storage';
$tmpDirs = [
    $tmpStoragePath.'/app/private',
    $tmpStoragePath.'/app/public',
    $tmpStoragePath.'/framework/cache/data',
    $tmpStoragePath.'/framework/sessions',
    $tmpStoragePath.'/framework/views',
    $tmpStoragePath.'/logs',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

require __DIR__.'/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->useStoragePath($tmpStoragePath);

$app->handleRequest(Request::capture());
