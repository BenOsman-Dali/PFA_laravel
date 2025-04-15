<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ❌ DO NOT manually set or remove headers here
// ❌ DO NOT use header_remove
// ✅ Let the CORS package handle everything

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Maintenance check...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoloader
require __DIR__.'/../vendor/autoload.php';

// Laravel boot
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
