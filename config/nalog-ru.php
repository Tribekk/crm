<?php

return [
    'enabled' => env('GIR_BO_ENABLED', false) && !empty(env('GIR_BO_URL', '')),
    'url' => env('GIR_BO_URL', ''),
    'login' => env('GIR_BO_LOGIN', ''),
    'password' => env('GIR_BO_PASSWORD', ''),
    'timeout' => env('GIR_BO_TIMEOUT', 60),
];
