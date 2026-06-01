<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/html; charset=utf-8');

echo '<h1>Clearing Laravel cache</h1>';

try {
    foreach (['optimize:clear', 'view:clear', 'cache:clear', 'route:clear', 'config:clear'] as $command) {
        echo '<p>Running '.$command.'...</p>';
        Artisan::call($command);
        echo '<pre>'.htmlspecialchars(Artisan::output()).'</pre>';
    }

    if (class_exists(\Spatie\ResponseCache\Facades\ResponseCache::class)) {
        echo '<p>Running responsecache:clear...</p>';
        Artisan::call('responsecache:clear');
        echo '<pre>'.htmlspecialchars(Artisan::output()).'</pre>';
    }

    echo '<h2>Done. <a href="/">Return home</a></h2>';

    $logFile = storage_path('logs/laravel.log');
    if (is_file($logFile)) {
        $lines = array_slice(file($logFile, FILE_IGNORE_NEW_LINES), -30);
        echo '<h3>Last 30 log lines</h3><pre style="background:#f4f4f4;padding:10px;overflow:auto;max-height:400px">';
        echo htmlspecialchars(implode("\n", $lines));
        echo '</pre>';
    }
} catch (Throwable $e) {
    echo '<p style="color:red">Error: '.htmlspecialchars($e->getMessage()).'</p>';
}
