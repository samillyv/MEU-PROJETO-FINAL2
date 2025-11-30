<?php
namespace Application;

use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\DBAL\DriverManager;

class Bootstrap
{
    public static function createEntityManager(array $config): EntityManager
    {
        // Configuração do Doctrine (vem do doctrine.local.php)
        $db = $config['doctrine']['connection'];
        $paths = $config['doctrine']['paths'];
        $orm = $config['doctrine']['orm'];

        // ORM Config
        $ormConfig = ORMSetup::createAttributeMetadataConfiguration(
            $paths,
            $orm['dev_mode']
        );

        $ormConfig->setProxyDir($orm['proxy_dir']);
        $ormConfig->setProxyNamespace($orm['proxy_namespace']);

        // Conexão DBAL
        $connection = [
            'driver'   => 'pdo_mysql',
            'host'     => $db['host'],
            'port'     => $db['port'],
            'user'     => $db['user'],
            'password' => $db['password'],
            'dbname'   => $db['dbname'],
            'charset'  => $db['charset'],
        ];

        // Criar EntityManager de forma correta
        return EntityManager::create($connection, $ormConfig);
    }
}
