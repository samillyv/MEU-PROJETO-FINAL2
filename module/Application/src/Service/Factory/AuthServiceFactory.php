<?php
// module/Application/src/Service/Factory/AuthServiceFactory.php

namespace Application\Service\Factory; // O namespace deve corresponder à sua pasta src/Service/Factory

use Psr\Container\ContainerInterface; // Corrigido para PSR-11
use Laminas\ServiceManager\Factory\FactoryInterface;
use Laminas\Authentication\AuthenticationService;
use Application\Service\AuthService;
use Doctrine\ORM\EntityManager;

class AuthServiceFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): AuthService
    {
        // Usa o alias padrão do DoctrineModule para obter o EntityManager
        $entityManager = $container->get('doctrine.entitymanager.orm_default'); 
        
        $authService = $container->get(AuthenticationService::class);

        return new AuthService($entityManager, $authService);
    }
}