<?php
// Vercel serverless entry: writable paths must live in /tmp
$db = '/tmp/database.sqlite';
if (!file_exists($db)) { copy(__DIR__ . '/../database/database.sqlite', $db); }
foreach (['/tmp/storage/framework/views','/tmp/storage/framework/cache/data','/tmp/storage/framework/sessions','/tmp/storage/logs','/tmp/storage/app'] as $d) {
    if (!is_dir($d)) { mkdir($d, 0777, true); }
}
putenv('DB_DATABASE=' . $db); $_ENV['DB_DATABASE'] = $db; $_SERVER['DB_DATABASE'] = $db;
require __DIR__ . '/../public/index.php';
