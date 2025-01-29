<?php

return [
    'notifyToken' => env('TELEGRAM_NOTIFY_BOT'),
    'saleChat' => [
        'chatId' => env('TELEGRAM_SALES_CHAT_ID'),
        'threadNewAgent' => env('TELEGRAM_SALES_THREAD_AGENT'),
        'threadReport' => env('TELEGRAM_SALES_THREAD_REPORT'),
    ],
];
