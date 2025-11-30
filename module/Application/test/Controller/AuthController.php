<?php
// module/Application/src/Controller/AuthController.php

namespace Application\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Laminas\Http\Request; // Importação essencial para tipagem da requisição
use Application\Service\AuthService;
use Application\Form\LoginForm; 

class AuthController extends AbstractActionController
{
    private AuthService $auth;
    private LoginForm $loginForm;

    public function __construct(AuthService $auth, LoginForm $loginForm)
    {
        $this->auth = $auth;
        $this->loginForm = $loginForm;
    }

    public function loginAction()
    {
        // 1. Verificar se o usuário já está logado
        if ($this->auth->hasIdentity()) {
            return $this->redirect()->toRoute('pet'); 
        }
        
        $form = $this->loginForm;
        
        /** @var Request $request */ // DOCBLOCK para ajudar o Intelephense!
        $request = $this->getRequest(); 

        // 2. Processar o formulário submetido (POST)
        if ($request->isPost()) {
            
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
                    // Redirecionar para evitar o reenvio do formulário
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
        return $this->redirect()->toRoute('auth', ['action' => 'login']); 
    }
}