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
    $app->handleRequest(Request::capture());
} catch (\Throwable $e) {
    file_put_contents(
        __DIR__ . '/../storage/logs/debug-render.log',
        $e->getMessage() . PHP_EOL . $e->getTraceAsString() . PHP_EOL,
        FILE_APPEND
    );

    http_response_code(500);
    echo 'Laravel request error: ' . $e->getMessage();
}