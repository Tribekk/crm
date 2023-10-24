<?php

return [
    'url' => env('TAGIM_API_URL', 'https://eis.yorobot.ru'),
    'method_purchase_find' => '/api/purchase/find',
    'method_purchase_from_eis' => '/api/purchase/fromEIS',
    'method_add' => '/api/kontur/send',
    'method_terror' => '/api/terrorists/find',
    'method_stoplist' => '/api/stopLists/find',
    'method_passport' => '/api/passports/find',
    'method_contracts' => '/api/contracts/expo',
    'method_bik' => '/api/bik/',
    'method_find_organization' => '/api/organizations/find',
];
