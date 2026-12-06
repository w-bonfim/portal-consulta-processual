<?php

namespace App\Controller;

use App\Repository\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FavoritoController extends AbstractController
{
    #[Route('/favoritos', name: 'favoritos', methods: ['GET'])]
    public function index(): Response
    {

        return $this->render('favoritos/index.html.twig');
    }

    #[Route('/favoritos/resultados', name: 'favoritos_resultados', methods: ['GET'])]
    public function resultados(Request $request, ProcessoRepository $processoRepository): Response
    {
        $ids = array_filter(array_map('intval', explode(',', $request->query->getString('ids'))));

        $processos = $ids ? $processoRepository->findBy(['id' => $ids], ['dataUltimaMov' => 'DESC']) : [];

        return $this->renderBlock('favoritos/index.html.twig', 'lista', ['processos' => $processos]);
    }
}
