<?php

use Laminas\ServiceManager\ServiceManager;

$config = require __DIR__ . '/application.config.php';

$container = new ServiceManager($config['service_manager'] ?? []);
$container->setService('config', $config);

return $container;
