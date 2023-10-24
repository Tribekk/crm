<?php

return [
    'all_certificates_valid' => env('ALL_CERTIFICATES_VALID', false),
    'cpverify' => [
        'bin' => env('CPVERIFY_BIN', '/opt/cprocsp/bin/amd64/cpverify'),
        # Если true, то будет взято hardcoded значение хеша по ГОСТУ, чтобы на dev машинах не падало подписание если не настроен cpverify
        # На прод площадке этот флаг не учитывается
        'fake' => env('CPVERIFY_FAKE', true),
    ],
    'cryptcp' => [
        'bin' => env('CRYPTCP_BIN', '/opt/cprocsp/bin/amd64/cryptcp'),
    ],
    'certmgr' => [
        'bin' => env('CERTMGR_BIN', '/opt/cprocsp/bin/amd64/certmgr'),
    ],
];
