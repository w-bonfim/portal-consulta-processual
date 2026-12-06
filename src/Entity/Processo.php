<?php

namespace App\Entity;

use App\Repository\ProcessoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoRepository::class)]
#[ORM\Index(name: 'idx_processo_ultima_mov', columns: ['data_ultima_mov'])]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30, unique: true)]
    private ?string $numeroProcesso = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_classe', referencedColumnName: 'cod_classe', nullable: false)]
    private ?Classe $classe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_assunto', referencedColumnName: 'cod_assunto', nullable: false)]
    private ?Assunto $assunto = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_sit', referencedColumnName: 'cod_sit', nullable: false)]
    private ?Situacao $situacao = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dataDistribuicao = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descricao = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dataUltimaMov = null;

    /**
     * @var Collection<int, ProcessoParte>
     */
    #[ORM\OneToMany(targetEntity: ProcessoParte::class, mappedBy: 'processo', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['id' => 'ASC'])]
    private Collection $partes;

    /**
     * @var Collection<int, Movimentacao>
     */
    #[ORM\OneToMany(targetEntity: Movimentacao::class, mappedBy: 'processo', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['dataMovimentacao' => 'DESC'])]
    private Collection $movimentacoes;

    public function __construct()
    {
        $this->partes = new ArrayCollection();
        $this->movimentacoes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroProcesso(): ?string
    {
        return $this->numeroProcesso;
    }

    public function setNumeroProcesso(string $numeroProcesso): static
    {
        $this->numeroProcesso = $numeroProcesso;

        return $this;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(?Classe $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    public function getAssunto(): ?Assunto
    {
        return $this->assunto;
    }

    public function setAssunto(?Assunto $assunto): static
    {
        $this->assunto = $assunto;

        return $this;
    }

    public function getSituacao(): ?Situacao
    {
        return $this->situacao;
    }

    public function setSituacao(?Situacao $situacao): static
    {
        $this->situacao = $situacao;

        return $this;
    }

    public function getDataDistribuicao(): ?\DateTimeImmutable
    {
        return $this->dataDistribuicao;
    }

    public function setDataDistribuicao(\DateTimeImmutable $dataDistribuicao): static
    {
        $this->dataDistribuicao = $dataDistribuicao;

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

    public function getDataUltimaMov(): ?\DateTimeImmutable
    {
        return $this->dataUltimaMov;
    }

    /**
     * @return Collection<int, ProcessoParte>
     */
    public function getPartes(): Collection
    {
        return $this->partes;
    }

    public function addParte(ProcessoParte $parte): static
    {
        if (!$this->partes->contains($parte)) {
            $this->partes->add($parte);
            $parte->setProcesso($this);
        }

        return $this;
    }

    public function removeParte(ProcessoParte $parte): static
    {
        $this->partes->removeElement($parte);

        return $this;
    }

    /**
     * @return Collection<int, Movimentacao>
     */
    public function getMovimentacoes(): Collection
    {
        return $this->movimentacoes;
    }

    public function addMovimentacao(Movimentacao $movimentacao): static
    {
        if (!$this->movimentacoes->contains($movimentacao)) {
            $this->movimentacoes->add($movimentacao);
            $movimentacao->setProcesso($this);

            $data = $movimentacao->getDataMovimentacao();
            if ($data !== null && ($this->dataUltimaMov === null || $data > $this->dataUltimaMov)) {
                $this->dataUltimaMov = $data;
            }
        }

        return $this;
    }

    public function removeMovimentacao(Movimentacao $movimentacao): static
    {
        $this->movimentacoes->removeElement($movimentacao);

        return $this;
    }
}
