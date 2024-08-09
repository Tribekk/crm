<?php

return [
    'api' => [
        'url' => env('BROKER_URL', 'https://broker.yofin.ru/api/v1'),
        'token' => env('BROKER_TOKEN', null),
    ],
];
