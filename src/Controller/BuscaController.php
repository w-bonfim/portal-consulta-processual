<?php

namespace App\Controller;

use App\Repository\ProcessoRepository;
use App\Repository\SituacaoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BuscaController extends AbstractController
{
    private const POR_PAGINA = 10;

    private const ORDENS = [
        'ultima_mov' => 'Última movimentação',
        'numero' => 'Número do processo',
        'distribuicao' => 'Data de distribuição',
    ];

    public function __construct(
        private ProcessoRepository $processoRepository,
        private SituacaoRepository $situacaoRepository,
    ) {
    }

    #[Route('/', name: 'busca', methods: ['GET'])]
    public function index(Request $request): Response
    {
        return $this->render('busca/index.html.twig', $this->dadosDaBusca($request));
    }

    #[Route('/busca/resultados', name: 'busca_resultados', methods: ['GET'])]
    public function resultados(Request $request): Response
    {
        return $this->renderBlock('busca/index.html.twig', 'resultados', $this->dadosDaBusca($request));
    }

    private function dadosDaBusca(Request $request): array
    {
        $filtros = [
            'numero' => trim($request->query->getString('numero')),
            'parte' => trim($request->query->getString('parte')),
            'situacao' => $request->query->getString('situacao'),
        ];

        $ordenar = $request->query->getString('ordenar', 'ultima_mov');
        if (!array_key_exists($ordenar, self::ORDENS)) {
            $ordenar = 'ultima_mov';
        }

        $totais = $this->processoRepository->totalPorSituacao($filtros);
        $total = array_sum($totais);
        $totalPaginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina = min(max(1, $request->query->getInt('pagina', 1)), $totalPaginas);

        return [
            'processos' => $this->processoRepository->buscar($filtros, $ordenar, $pagina, self::POR_PAGINA),
            'filtros' => $filtros,
            'ordenar' => $ordenar,
            'ordens' => self::ORDENS,
            'situacoes' => $this->situacaoRepository->opcoes(),
            'totais' => $totais,
            'total' => $total,
            'pagina' => $pagina,
            'totalPaginas' => $totalPaginas,
            'inicio' => ($pagina - 1) * self::POR_PAGINA + 1,
        ];
    }
}
