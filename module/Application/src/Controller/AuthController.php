<?php
// module/Application/src/Controller/AuthController.php

namespace Application\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Laminas\Http\Request; // ESSENCIAL para o getRequest()
use Application\Service\AuthService;
use Application\Form\LoginForm; 

class AuthController extends AbstractActionController
{
    private AuthService $auth;
    private LoginForm $loginForm;

    // Construtor com injeção de dependência
    public function __construct(AuthService $auth, LoginForm $loginForm)
    {
        $this->auth = $auth;
        $this->loginForm = $loginForm;
    }

    public function loginAction()
    {
        if ($this->auth->hasIdentity()) {
            // Redireciona para o CRUD de Pets
            return $this->redirect()->toRoute('pet'); 
        }
        
        $form = $this->loginForm;
        
        /** @var Request $request */ 
        $request = $this->getRequest(); 

        if ($request->isPost()) {
            
            // Usamos toArray() para garantir que os dados POST sejam um array limpo
            $data = $request->getPost()->toArray(); 
            $form->setData($data);

            if ($form->isValid()) {
                $validatedData = $form->getData();
                $email = $validatedData['email'];
                $password = $validatedData['password'];

                $result = $this->auth->authenticate($email, $password);

                if ($result->isValid()) {
                    $this->flashMessenger()->addSuccessMessage('Login realizado com sucesso!');
                    return $this->redirect()->toRoute('pet'); 
                } else {
                    $this->flashMessenger()->addErrorMessage('Credenciais inválidas. Tente novamente.');
                    // PRG (Post/Redirect/Get) para evitar reenvio
                    return $this->redirect()->refresh(); 
                }
            }
        }

        return new ViewModel([
            'form' => $form
        ]);
    }

    public function logoutAction()
    {
        $this->auth->clearIdentity();
        $this->flashMessenger()->addInfoMessage('Você foi desconectado com sucesso.');
        // Redireciona para o login
        return $this->redirect()->toRoute('auth', ['action' => 'login']); 
    }
}