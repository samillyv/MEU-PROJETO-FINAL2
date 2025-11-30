<?php

return [
    'modules' => [
        'Application',
        'Laminas\Router',
        'Laminas\Validator',
        'DoctrineModule', // Módulo base do Doctrine
        'DoctrineORMModule', // Módulo de integração do ORM
        // ... outros módulos
        // ...
    ],

    'module_listener_options' => [
        'config_glob_paths' => [
            __DIR__ . '/autoload/{,*.}{global,local}.php',
        ],
        'module_paths' => [
            './module',
            './vendor',
        ],
    ],

    'service_manager' => [
        'factories' => [
            'Application' => function ($container) {
                return new Laminas\Mvc\Application(
                    $container->get('config'),
                    $container
                );
            },
        ],
    ],
];
