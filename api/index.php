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
if (isset($_GET['debug'])) { header('Content-Type: text/plain'); echo 'php '.PHP_VERSION."\n"; echo 'pdo_sqlite '.(extension_loaded('pdo_sqlite')?'yes':'no')."\n"; echo 'vendor '.(file_exists(__DIR__.'/../vendor/autoload.php')?'yes':'no')."\n"; echo 'dbfile '.(file_exists(__DIR__.'/../database/database.sqlite')?'yes':'no')."\n"; echo 'public '.(file_exists(__DIR__.'/../public/index.php')?'yes':'no')."\n"; echo 'bootstrap '.(file_exists(__DIR__.'/../bootstrap/app.php')?'yes':'no')."\n"; echo 'appkey '.(getenv('APP_KEY')?'set':'missing')."\n"; exit; }
try { require __DIR__ . '/../public/index.php'; } catch (Throwable $e) { http_response_code(500); header('Content-Type: text/plain'); echo get_class($e).': '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine(); }
