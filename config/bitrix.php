<?php

# Конфиг для ЦФК-Партнер

return [
    'webhook-url' => env('BITRIX_WEBHOOK_URL'),
    'version' => env('BITRIX_API_VERSION', '1.36'),
    'disk-id' => env('BITRIX_DISK_ID', 3),
];
