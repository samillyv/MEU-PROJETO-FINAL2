<?php
// module/Application/config/module.config.php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Segment;
use Laminas\ServiceManager\Factory\InvokableFactory;
use Laminas\Authentication\AuthenticationService;
use Application\Controller;
use Application\Service;
use Application\Form\LoginForm;
// Importamos a Factory do namespace Service\Factory
use Application\Service\Factory\AuthControllerFactory; 
use Application\Service\Factory\AuthServiceFactory; 
use Doctrine\ORM\EntityManager;

return [
    // ... (ROTAS e outras configs) ...

    'service_manager' => [
        'factories' => [
            AuthenticationService::class => InvokableFactory::class,
            // A Factory agora é referenciada do namespace correto
            Service\AuthService::class => AuthServiceFactory::class, 
            LoginForm::class => InvokableFactory::class,
        ],
    ],

    'controllers' => [
        'factories' => [
            // AQUI está o ponto chave: Usamos a Factory que está em src/Service/Factory
            Controller\AuthController::class => AuthControllerFactory::class, 
            
            // Adicionar o PetController aqui futuramente
        ],
    ],
    
    // ... (restante das configurações) ...
];