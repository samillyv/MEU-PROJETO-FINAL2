<?php
// module/Application/src/Service/Factory/AuthControllerFactory.php

namespace Application\Service\Factory; // O namespace deve corresponder à sua pasta src/Service/Factory

use Psr\Container\ContainerInterface; // Corrigido para PSR-11
use Laminas\ServiceManager\Factory\FactoryInterface;
use Application\Controller\AuthController;
use Application\Service\AuthService;
use Application\Form\LoginForm;

class AuthControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): AuthController
    {
        $authService = $container->get(AuthService::class);
        $loginForm = $container->get(LoginForm::class); 

        return new AuthController($authService, $loginForm);
    }
}