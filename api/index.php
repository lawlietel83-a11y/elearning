<?php

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');

// Hapus file cache bootstrap bawaan jika terbawa dari GitHub agar tidak memuat PailServiceProvider
foreach (['packages.php', 'services.php', 'config.php', 'routes-v7.php'] as $cacheFile) {
    $cachedPath = dirname(__DIR__) . '/bootstrap/cache/' . $cacheFile;
    if (file_exists($cachedPath)) {
        @unlink($cachedPath);
    }
}

/**
 * Vercel entry point for the community PHP runtime.
 * Laravel's writable storage is redirected to /tmp because deployment files are read-only.
 */
$storagePath = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'elearning-laravel-storage';
putenv('LARAVEL_STORAGE_PATH=' . $storagePath);
$_ENV['LARAVEL_STORAGE_PATH'] = $storagePath;
$_SERVER['LARAVEL_STORAGE_PATH'] = $storagePath;

foreach ([
    $storagePath,
    $storagePath . '/app/private',
    $storagePath . '/app/public',
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
] as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
}

require dirname(__DIR__) . '/public/index.php';
