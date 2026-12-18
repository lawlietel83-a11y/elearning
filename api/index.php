<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '1');

$storagePath = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'elearning-laravel-storage';
putenv('LARAVEL_STORAGE_PATH=' . $storagePath);
$_ENV['LARAVEL_STORAGE_PATH'] = $storagePath;
$_SERVER['LARAVEL_STORAGE_PATH'] = $storagePath;

// Arahkan cache bootstrap Laravel ke /tmp karena folder deployment Vercel bersifat read-only
$bootstrapCache = $storagePath . '/bootstrap/cache';
putenv('APP_PACKAGES_CACHE=' . $bootstrapCache . '/packages.php');
putenv('APP_SERVICES_CACHE=' . $bootstrapCache . '/services.php');
putenv('APP_CONFIG_CACHE=' . $bootstrapCache . '/config.php');
putenv('APP_ROUTES_CACHE=' . $bootstrapCache . '/routes-v7.php');
putenv('APP_EVENTS_CACHE=' . $bootstrapCache . '/events.php');

foreach ([
    $storagePath,
    $bootstrapCache,
    $storagePath . '/app/private',
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
] as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
}

require dirname(__DIR__) . '/public/index.php';
