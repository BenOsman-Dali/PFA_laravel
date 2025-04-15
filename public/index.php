<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 🛑 Remove any previous CORS headers (e.g., from Apache)
//header_remove("Access-Control-Allow-Origin");
//header_remove("Access-Control-Allow-Methods");
//header_remove("Access-Control-Allow-Headers");

// ✅ Set your custom CORS headers
//header("Access-Control-Allow-Origin: http://172.20.200.11");
//header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
//header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// ✅ Handle preflight OPTIONS requests directly
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
