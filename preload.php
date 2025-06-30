<?php
require __DIR__ . '/vendor/autoload.php';
$map = require __DIR__ . '/bootstrap/cache/classes.php';
foreach ($map as $class => $path) {
    opcache_preload($path);
}
