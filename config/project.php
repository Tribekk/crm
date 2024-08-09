<?php
$env = env('APP_ENV');

return [
    'bid' => [
        /**
         * Режим рассмотрение заявок. Данный параметр регулирует кем будет производиться рассмотрение заявки.
         *
         * Возможные значение:
         *
         * local - Локальное рассмотрение заявок. В таком режиме заявка никуда не отправляется на рассмотрение,
         * а передается менеджеру партнера.
         *
         * yofin - Заявки отправляются на маркет-плейс YoFin. В данном случае подключается модуль интеграции.
         */
        'consideration' => 'local',

        //'createMode' => 'lite',

        /** Если consideration равен local, то менеджеру опционально доступен функционал подбора банков с YoFin */
        'bank-selection' => false,

        'banks' => [],

        'products' => [
            /** Банковские гарантии */
            'bg',

            /** Кредиты */
            'credit',

            /** Лизинг */
            'leasing',

            /** Факторинг */
            'factoring',

            /** ВЭД */
            'fea'
        ],
    ],

    /** Источник данных для получения данных по организации */
    'data-source' => [
        'type' => 'free',
    ],

    'sources' => [
        'digital-face' => [],
        'kontur' => [],
        'girbo' => [],
    ],

    'employees' => [
        'rates' => false
    ],
    'acts' => [
        'enabled' => false
    ],

    'gos-base' => [
        'enabled' => false,
        'generate-project' => false,
        'uploading' => [
            'enabled' => false,
        ],
    ],

    'crm' => [
        /**
         * Какая CRM система подключена
         */
        'type' => 'bitrix',

        /**
         * Включение интеграции с CRM системой
         */
        'enabled' => false,

        'bitrix' => [
            'login' => '',
            'password' => '',
        ],

        'amocrm' => [],
    ],

    /** Модуль ЭДО (edms - Electronic Document Management System)- */
    'edms' => [
        /** Включение модуля новостей */
        'enabled' => false
    ],

    'news' => [
        /** Включение модуля новостей */
        'enabled' => false
    ],

    'metric' => [
        //https://metrika.yandex.ru/
        'google' => [
            'enabled' => true,
            'id' => 'G-BB60PLV9T3',
        ],
        'yandex' => [
            'enabled' => $env === 'production' ? env('YANDEX_METRIC_ENABLED', true) : env('YANDEX_METRIC_ENABLED', false),
            'id' => '95640505',
            'clickmap' => true,
            'trackLinks' => true,
            'accurateTrackBounce' => true,
            'webvisor' => true,
        ]
    ],

    'tilda' => [
        /** Включение модуля Tilda */
        'enabled' => false
    ],

    'calculator' => [
        /** Включение модуля калькулятор */
        'enabled' => false
    ],

    'theme' => [
        /** */
        'primary-color' => ''
    ],
];
