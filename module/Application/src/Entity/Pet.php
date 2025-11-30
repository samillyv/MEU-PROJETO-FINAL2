<?php
namespace Application\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "pets")]
class Pet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    private ?int $id = null;

    #[ORM\Column(type: "string", length: 150)]
    private string $nome;

    #[ORM\Column(type: "string", length: 100)]
    private string $especie;

    #[ORM\Column(type: "string", length: 100, nullable: true)]
    private ?string $raca = null;

    #[ORM\Column(type: "string", length: 20, nullable: true)]
    private ?string $sexo = null;

    #[ORM\Column(type: "integer", nullable: true)]
    private ?int $idade = null;

    #[ORM\Column(type: "string", length: 150)]
    private string $tutor;

    #[ORM\Column(type: "string", length: 30, nullable: true)]
    private ?string $telefone = null;

    /**
     * Armazena o nome/ caminho do arquivo da imagem (ex: pets/12345.jpg)
     */
    #[ORM\Column(type: "string", length: 255, nullable: true)]
    private ?string $imagem = null;

    #[ORM\Column(type: "text", nullable: true)]
    private ?string $observacoes = null;

    #[ORM\Column(type: "datetime_immutable")]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    // --- getters e setters ---

    public function getId(): ?int { return $this->id; }

    public function getNome(): string { return $this->nome; }
    public function setNome(string $nome): self { $this->nome = $nome; return $this; }

    public function getEspecie(): string { return $this->especie; }
    public function setEspecie(string $especie): self { $this->especie = $especie; return $this; }

    public function getRaca(): ?string { return $this->raca; }
    public function setRaca(?string $raca): self { $this->raca = $raca; return $this; }

    public function getSexo(): ?string { return $this->sexo; }
    public function setSexo(?string $sexo): self { $this->sexo = $sexo; return $this; }

    public function getIdade(): ?int { return $this->idade; }
    public function setIdade(?int $idade): self { $this->idade = $idade; return $this; }

    public function getTutor(): string { return $this->tutor; }
    public function setTutor(string $tutor): self { $this->tutor = $tutor; return $this; }

    public function getTelefone(): ?string { return $this->telefone; }
    public function setTelefone(?string $telefone): self { $this->telefone = $telefone; return $this; }

    public function getImagem(): ?string { return $this->imagem; }
    public function setImagem(?string $imagem): self { $this->imagem = $imagem; return $this; }

    public function getObservacoes(): ?string { return $this->observacoes; }
    public function setObservacoes(?string $observacoes): self { $this->observacoes = $observacoes; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
