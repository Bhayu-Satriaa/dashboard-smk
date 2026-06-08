<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

define('LARAVEL_BASE', dirname(__DIR__));

if (file_exists($maintenance = LARAVEL_BASE.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

if (!is_writable(LARAVEL_BASE.'/storage')) {
    $viewPath = sys_get_temp_dir() . '/framework/views';
    if (!is_dir($viewPath)) {
        @mkdir($viewPath, 0777, true);
    }
    if (is_dir($viewPath) && is_writable($viewPath)) {
        $_ENV['VIEW_COMPILED_PATH'] = $viewPath;
        $_SERVER['VIEW_COMPILED_PATH'] = $viewPath;
        putenv('VIEW_COMPILED_PATH=' . $viewPath);
    }
}

require LARAVEL_BASE.'/vendor/autoload.php';

$app = require_once LARAVEL_BASE.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
