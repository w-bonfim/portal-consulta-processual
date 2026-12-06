<?php

namespace App\Controller;

use App\Entity\Processo;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProcessoController extends AbstractController
{
    #[Route('/processos/{id}', name: 'processo_detalhe', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detalhe(Processo $processo): Response
    {
        return $this->render('processo/detalhe.html.twig', ['processo' => $processo]);
    }

    #[Route('/processos/{id}/painel', name: 'processo_painel', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function painel(Processo $processo): Response
    {
        return $this->render('processo/_conteudo.html.twig', ['processo' => $processo]);
    }
}
