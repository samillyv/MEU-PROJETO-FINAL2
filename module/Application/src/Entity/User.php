<?php
// module/Application/src/Entity/User.php

namespace Application\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="users")
 */
class User
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    protected $id;

    /**
     * @ORM\Column(type="string", length=255, unique=true)
     */
    protected $email;

    /**
     * @ORM\Column(type="string", length=255)
     */
    protected $password; // Armazenará o hash da senha
    
    // --- Getters ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    // --- Setters ---

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    /**
     * Salva a senha já em formato HASH.
     */
    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }
}