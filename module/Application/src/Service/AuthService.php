<?php
// module/Application/src/Service/AuthService.php

namespace Application\Service;

use Laminas\Authentication\Result;
use Laminas\Authentication\AuthenticationService;
use Laminas\Crypt\Password\Bcrypt;
use Application\Entity\User;
use Doctrine\ORM\EntityManager;

class AuthService
{
    private AuthenticationService $authService;
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager, AuthenticationService $authService)
    {
        $this->entityManager = $entityManager;
        $this->authService = $authService;
    }

    public function authenticate(string $email, string $password): Result
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);

        if (!$user) {
            return new Result(Result::FAILURE_IDENTITY_NOT_FOUND, $email, ['E-mail não encontrado.']);
        }
        
        $bcrypt = new Bcrypt();
        if (!$bcrypt->verify($password, $user->getPassword())) {
            return new Result(Result::FAILURE_CREDENTIAL_INVALID, $email, ['Senha incorreta.']);
        }
        
        $this->authService->getStorage()->write($user->getId());

        return new Result(Result::SUCCESS, $user->getId());
    }
    
    public function hasIdentity(): bool
    {
        return $this->authService->hasIdentity();
    }
    
    public function clearIdentity(): void
    {
        $this->authService->clearIdentity();
    }
}