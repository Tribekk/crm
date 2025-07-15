<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

if (!function_exists('opcache_preload')) {
    return;
}

$classMap = require __DIR__ . '/vendor/composer/autoload_classmap.php';

foreach ($classMap as $file) {
    opcache_preload($file);
}
