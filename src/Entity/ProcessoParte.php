<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_processo_parte_polo', columns: ['processo_id', 'parte_id', 'cod_polo'])]
class ProcessoParte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'partes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Processo $processo = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Parte $parte = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_polo', referencedColumnName: 'cod_polo', nullable: false)]
    private ?Polo $polo = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProcesso(): ?Processo
    {
        return $this->processo;
    }

    public function setProcesso(?Processo $processo): static
    {
        $this->processo = $processo;

        return $this;
    }

    public function getParte(): ?Parte
    {
        return $this->parte;
    }

    public function setParte(?Parte $parte): static
    {
        $this->parte = $parte;

        return $this;
    }

    public function getPolo(): ?Polo
    {
        return $this->polo;
    }

    public function setPolo(?Polo $polo): static
    {
        $this->polo = $polo;

        return $this;
    }
}
