<?php

require __DIR__ . '/../vendor/autoload.php';

// Prepare temporary directory for Vercel
$tmpDir = '/tmp';
if (!is_dir($tmpDir . '/storage/framework/views')) {
    mkdir($tmpDir . '/storage/framework/views', 0755, true);
}
if (!is_dir($tmpDir . '/storage/framework/cache')) {
    mkdir($tmpDir . '/storage/framework/cache', 0755, true);
}
if (!is_dir($tmpDir . '/storage/framework/sessions')) {
    mkdir($tmpDir . '/storage/framework/sessions', 0755, true);
}
if (!is_dir($tmpDir . '/bootstrap/cache')) {
    mkdir($tmpDir . '/bootstrap/cache', 0755, true);
}

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
