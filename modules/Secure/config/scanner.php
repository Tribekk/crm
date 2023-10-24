<?php

return [
    'priority_values' => [
        'bid' => 27809,
        'signature' => 10,
        'id' => 10,
        'number' => 10,
        'agent' => 10,
        'subUser' => 10,
        'agentAct' => 10,
        'user' => 10,
        'logFiling' => 10,
        'entity' => 10,
        'news' => 1,
        'calculator' => 1,
        'admin' => 1,
        'bank' => 1,
        'curator' => 1,
        'task' => 1,
        'documentName' => 'doc_anketa',
        'page' => 1,
        'itemsPerPage' => 5,
    ],
    'custom_values' => [
        '/api/internal/myrequest/document/generate/{myRequest}' => [
            'name' => 'doc_bg_project'
        ],
    ],

    'credentials_keys' => [
        'login' => 'email',
        'password' => 'password',
    ],
    'host' => 'http://nginx:80/',
    //'host' => 'https://fin.yorobot.ru:9000/',
    'auth_uri' => '',
    'users' => [
        'guest' => [
            'guest' => true,
        ],
        'agent' => [
            'login' => 'test-secure@agent.test',
            'password' => 'q8V-SmS-jBQ-2FD',
        ],
        'sub-agent' => [
            'login' => 'test-secure@subagent.test',
            'password' => 'q8V-SmS-jBQ-2FD',
        ],
        'bank' => [
            'login' => 'test-secure@admin.test',
            'password' => 'q8V-SmS-jBQ-2FD',
        ],
    ],
];
