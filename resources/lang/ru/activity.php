<?php

return [
    'App\Models\User' => [
        'fio' => 'ФИО',
        'email' => 'Email',
        'phone' => 'Телефон',
        'type' => 'Тип',
        'password' => 'Пароль',
        'logo' => 'Лого',
        'is_blocked' => 'Заблокирован',
        'receive_email' => 'Получение Email уведомлений',
        'notification_settings' => 'Настройки уведомлений',
    ],
    'App\Models\User\AgentUser' => [
        'manager_id' => 'Менеджер',
        'status' => 'Статус агента',
        'account_number' => 'Расчётный счёт',
        'bank_account_number' => 'Корреспондентский счёт',
        'bank_bik' => 'БИК банка',
        'bank_name' => 'Наименование банка',
        'based_on' => 'Документ, на основании которого действует руководитель',
        'fio' => 'ФИО руководителя',
        'position' => 'Должность руководителя',
        'taxation_system' => 'Система налогообложения',
    ],

    'App\Models\Bid' => [
        'external_id' => 'Внешний ID',
        'source' => 'Ресурс',
        'bank_slug' => 'Банк',
        'status' => 'Статус',
        'number_request' => 'Номер заявки',
        'auto_offer' => 'Автопредложение',
    ],
];
