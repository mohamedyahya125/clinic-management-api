<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Vercel Serverless Storage Setup
|--------------------------------------------------------------------------
*/
$appStorage = '/tmp/storage';
$appCache = '/tmp/bootstrap/cache';

$dirs = [
    $appStorage . '/app/public',
    $appStorage . '/framework/views',
    $appStorage . '/framework/cache/data',
    $appStorage . '/framework/sessions',
    $appStorage . '/logs',
    $appCache
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Redirect cache & storage paths to /tmp
putenv("APP_STORAGE_PATH={$appStorage}");
putenv("BOOTSTRAP_CACHE_PATH={$appCache}");

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/
require __DIR__ . '/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/
$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->useStoragePath($appStorage);

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
