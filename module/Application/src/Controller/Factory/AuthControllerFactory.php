<?php
// module/Application/src/Controller/Factory/AuthControllerFactory.php

namespace Application\Controller\Factory;

use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Application\Controller\AuthController;
use Application\Service\AuthService;
use Application\Form\LoginForm;

class AuthControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): AuthController
    {
        // 1. Obtém o AuthService
        $authService = $container->get(AuthService::class);
        
        // 2. Cria o LoginForm
        $loginForm = $container->get(LoginForm::class); 

        return new AuthController($authService, $loginForm);
    }
}