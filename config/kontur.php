<?php

return [
    'url' => env('KONTUR_API_URL', 'https://focus-api.kontur.ru'),
    'version' => env('KONTUR_API_VER', '/api3'),
    'token' => env('KONTUR_API_KEY', ''),
    'base' => [
        'method_req' =>  '/req',
        'method_analytics' =>  '/analytics',
        'method_egr_details' =>  '/egrDetails',
    ],
    'affiliates' => [
        'method_req' =>  '/companyAffiliates/req',
        'method_analytics' =>  '/companyAffiliates/analytics',
        'method_egr_details' =>  '/companyAffiliates/egrDetails',
    ],
    'method_licenses' =>  '/licences',
    'method_buh' =>  '/buh',
    'method_contacts' =>  '/contacts',
    'method_fns_blocked' =>  '/fnsBlockedBankAccounts',
    'method_company_affiliates_req' =>  '/companyAffiliates/req',
    'method_company_affiliates' =>  '/companyAffiliates',
    'method_gov_purchases_of_participant'=>'/govPurchasesOfParticipant',
    'method_excerpt'=>'/excerpt',
    'method_sites'=>'/sites',
    'method_stat'=>'/stat',
];
