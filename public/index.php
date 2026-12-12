<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));


// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

try {
    file_put_contents(
        __DIR__ . '/../storage/logs/boot-debug.log',
        "BEFORE HANDLE REQUEST\n",
        FILE_APPEND
    );

    $app->handleRequest(Request::capture());

    file_put_contents(
        __DIR__ . '/../storage/logs/boot-debug.log',
        "AFTER HANDLE REQUEST\n",
        FILE_APPEND
    );
} catch (\Throwable $e) {
    file_put_contents(
        __DIR__ . '/../storage/logs/boot-debug.log',
        get_class($e) . ': ' . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n",
        FILE_APPEND
    );

    http_response_code(500);
    echo 'LARAVEL_ERROR: ' . $e->getMessage();
}