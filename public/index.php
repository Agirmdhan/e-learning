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
    error_log("EDUNOTIFY DEBUG: BEFORE HANDLE REQUEST");

    $app->handleRequest(Request::capture());

    error_log("EDUNOTIFY DEBUG: AFTER HANDLE REQUEST");
} catch (\Throwable $e) {
    error_log("EDUNOTIFY DEBUG ERROR: " . $e);

    http_response_code(500);
    echo 'LARAVEL_ERROR: ' . $e->getMessage();
}