<?php

namespace App\Repository;

use App\Entity\Processo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Processo>
 */
class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    public function buscar(array $filtros, string $ordenar, int $pagina, int $porPagina): array
    {
        $qb = $this->consultaComFiltros($filtros);

        if ($ordenar === 'numero') {
            $qb->orderBy('p.numeroProcesso', 'ASC');
        } elseif ($ordenar === 'distribuicao') {
            $qb->orderBy('p.dataDistribuicao', 'DESC');
        } else {
            $qb->orderBy('p.dataUltimaMov', 'DESC');
        }

        return $qb
            ->addOrderBy('p.id', 'ASC')
            ->setFirstResult(($pagina - 1) * $porPagina)
            ->setMaxResults($porPagina)
            ->getQuery()
            ->getResult();
    }

    public function totalPorSituacao(array $filtros): array
    {
        $linhas = $this->consultaComFiltros($filtros)
            ->select('s.slug, COUNT(DISTINCT p.id) AS total')
            ->groupBy('s.slug')
            ->getQuery()
            ->getArrayResult();

        $totais = [];
        foreach ($linhas as $linha) {
            $totais[$linha['slug']] = (int) $linha['total'];
        }

        return $totais;
    }

    private function consultaComFiltros(array $filtros): QueryBuilder
    {
        $qb = $this->createQueryBuilder('p')
            ->join('p.situacao', 's');

        if (!empty($filtros['numero'])) {
            $qb->andWhere('p.numeroProcesso LIKE :numero')
                ->setParameter('numero', '%'.$filtros['numero'].'%');
        }

        if (!empty($filtros['parte'])) {
            $qb->andWhere('p.id IN (
                    SELECT IDENTITY(pp.processo) FROM App\Entity\ProcessoParte pp
                    JOIN pp.parte pa
                    WHERE pa.nome LIKE :parte
                )')
                ->setParameter('parte', '%'.$filtros['parte'].'%');
        }

        if (!empty($filtros['situacao'])) {
            $qb->andWhere('s.slug = :situacao')
                ->setParameter('situacao', $filtros['situacao']);
        }

        return $qb;
    }
}
