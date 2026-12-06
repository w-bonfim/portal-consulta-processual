<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(name: 'idx_mov_processo_data', columns: ['processo_id', 'data_movimentacao'])]
class Movimentacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'movimentacoes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Processo $processo = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_tipo_mov', referencedColumnName: 'cod_tipo_mov', nullable: false)]
    private ?TipoMovimento $tipoMovimento = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dataMovimentacao = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descricao = null;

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

    public function getTipoMovimento(): ?TipoMovimento
    {
        return $this->tipoMovimento;
    }

    public function setTipoMovimento(?TipoMovimento $tipoMovimento): static
    {
        $this->tipoMovimento = $tipoMovimento;

        return $this;
    }

    public function getDataMovimentacao(): ?\DateTimeImmutable
    {
        return $this->dataMovimentacao;
    }

    public function setDataMovimentacao(\DateTimeImmutable $dataMovimentacao): static
    {
        $this->dataMovimentacao = $dataMovimentacao;

        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): static
    {
        $this->descricao = $descricao;

        return $this;
    }
}
