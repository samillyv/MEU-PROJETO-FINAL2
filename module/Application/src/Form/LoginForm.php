<?php
// module/Application/src/Form/LoginForm.php

namespace Application\Form;

use Laminas\Form\Form;

class LoginForm extends Form
{
    public function __construct($name = 'login')
    {
        // Necessário chamar o construtor pai
        parent::__construct($name);

        $this->add([
            'name' => 'email',
            'type' => 'Text',
            'options' => [
                'label' => 'E-mail:',
            ],
            'attributes' => [
                'required' => 'required',
            ],
        ]);

        $this->add([
            'name' => 'password',
            'type' => 'Password',
            'options' => [
                'label' => 'Senha:',
            ],
            'attributes' => [
                'required' => 'required',
            ],
        ]);

        $this->add([
            'name' => 'submit',
            'type' => 'Submit',
            'attributes' => [
                'value' => 'Entrar',
                'id'    => 'submitbutton',
                'class' => 'btn btn-primary',
            ],
        ]);
    }
}