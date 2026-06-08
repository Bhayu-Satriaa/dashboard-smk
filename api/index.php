<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

define('LARAVEL_BASE', dirname(__DIR__));

if (file_exists($maintenance = LARAVEL_BASE.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

if (!is_writable(LARAVEL_BASE.'/storage')) {
    $_ENV['VIEW_COMPILED_PATH'] = sys_get_temp_dir();
    $_SERVER['VIEW_COMPILED_PATH'] = sys_get_temp_dir();
    putenv('VIEW_COMPILED_PATH=' . sys_get_temp_dir());
}

require LARAVEL_BASE.'/vendor/autoload.php';

$app = require_once LARAVEL_BASE.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
