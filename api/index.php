<?php
ini_set('display_errors','1'); error_reporting(E_ALL);
// Vercel serverless entry: writable paths must live in /tmp
$db = '/tmp/database.sqlite';
if (!file_exists($db)) { copy(__DIR__ . '/../database/database.sqlite', $db); }
foreach (['/tmp/storage/framework/views','/tmp/storage/framework/cache/data','/tmp/storage/framework/sessions','/tmp/storage/logs','/tmp/storage/app','/tmp/bootstrap/cache'] as $d) {
    if (!is_dir($d)) { mkdir($d, 0777, true); }
}
$env = [
    'DB_DATABASE' => $db,
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'SESSION_DRIVER' => 'cookie',
    'CACHE_STORE' => 'array',
    'LOG_CHANNEL' => 'stderr',
    'APP_CONFIG_CACHE' => '/tmp/bootstrap/cache/config.php',
    'APP_ROUTES_CACHE' => '/tmp/bootstrap/cache/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/bootstrap/cache/services.php',
    'APP_PACKAGES_CACHE' => '/tmp/bootstrap/cache/packages.php',
    'APP_EVENTS_CACHE' => '/tmp/bootstrap/cache/events.php',
];
foreach ($env as $k => $v) { putenv("$k=$v"); $_ENV[$k] = $v; $_SERVER[$k] = $v; }
require __DIR__ . '/../public/index.php';
