<?php
// Vercel serverless entry: writable paths must live in /tmp
$db = '/tmp/database.sqlite';
if (!file_exists($db)) { copy(__DIR__ . '/../database/database.sqlite', $db); }
foreach (['/tmp/storage/framework/views','/tmp/storage/framework/cache/data','/tmp/storage/framework/sessions','/tmp/storage/logs','/tmp/storage/app/public','/tmp/bootstrap/cache'] as $d) {
    if (!is_dir($d)) { mkdir($d, 0777, true); }
}
// Keep the committed provider manifests: an empty /tmp bootstrap/cache
// loses services/packages and breaks provider registration (view etc).
foreach (['services.php', 'packages.php'] as $f) {
    $src = __DIR__ . '/../bootstrap/cache/' . $f;
    $dst = '/tmp/bootstrap/cache/' . $f;
    if (!file_exists($dst) && file_exists($src)) { copy($src, $dst); }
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

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
require __DIR__ . '/../vendor/autoload.php';
/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');
$app->handleRequest(Request::capture());
