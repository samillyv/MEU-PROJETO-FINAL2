<?php

return [
    'doctrine' => [
        'connection' => [
            'host' => '127.0.0.1',
            'port' => '3306',
            'user' => 'root',
            'password' => '',
            'dbname' => 'meu_banco',
            'charset' => 'utf8mb4',
        ],

        'paths' => [
            __DIR__ . '/../../module/Application/src/Entity',
        ],

        'orm' => [
            'dev_mode' => true,
            'proxy_dir' => __DIR__ . '/../../data/DoctrineORMModule/Proxy',
            'proxy_namespace' => 'DoctrineORMModule\Proxy',
        ],
    ],
];
