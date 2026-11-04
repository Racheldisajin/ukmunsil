<?php

declare(strict_types=1);

/**
 * Vercel Serverless Entrypoint for Laravel.
 * Maps writable directories to /tmp for ephemeral serverless execution.
 */
$tmpStorage = '/tmp/storage';
$subDirs = [
    $tmpStorage.'/framework/views',
    $tmpStorage.'/framework/sessions',
    $tmpStorage.'/framework/cache',
    $tmpStorage.'/framework/cache/data',
    $tmpStorage.'/logs',
    $tmpStorage.'/app/public',
];

foreach ($subDirs as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Set runtime environment variables for serverless compatibility
putenv("VIEW_COMPILED_PATH={$tmpStorage}/framework/views");
putenv("APP_SERVICES_CACHE={$tmpStorage}/services.php");
putenv("APP_PACKAGES_CACHE={$tmpStorage}/packages.php");
putenv("APP_CONFIG_CACHE={$tmpStorage}/config.php");
putenv("APP_ROUTES_CACHE={$tmpStorage}/routes.php");
putenv("APP_EVENTS_CACHE={$tmpStorage}/events.php");

// Forward to public/index.php
require __DIR__.'/../public/index.php';
