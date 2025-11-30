<?php
// config/autoload/doctrine.local.php
return [
    'doctrine' => [

        // 1) Configuração da conexão (substitua pelos seus valores)
        'connection' => [
            'params' => [
                'driver'   => 'pdo_mysql',      // usa PDO MySQL
                'host'     => 'localhost',      // ou 'localhost'
                'port'     => '3306',
                'user'     => 'meupet@gmail.com',           // <--- altere aqui
                'password' => '0000', // <--- altere aqui
                'dbname'   => 'projeto_meu_pet',     // <--- altere aqui
                'charset'  => 'utf8mb4',
            ],
        ],

        // 2) Onde estão as suas Entities (paths)
        // Ajuste se suas entidades estiverem em outro lugar
        'paths' => [
            __DIR__ . '/../../module/Application/src/Entity',
        ],

        // 3) Configs do ORM
        'orm' => [
            // Em desenvolvimento deixe true; em produção coloque false e use cache real
            'dev_mode'        => true,
            'proxy_dir'       => 'data/DoctrineORM/Proxy',
            'proxy_namespace' => 'DoctrineORM\Proxy',
        ],
    ],
];
