<?php

namespace App\Controller;

use App\Repository\PieceRepository;
use App\Service\StatistiquesAtelier;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PieceController extends AbstractController
{
    #[Route('/pieces', name: 'pieces_index')]
    public function index(PieceRepository $pieces, StatistiquesAtelier $statistiques): Response
    {
        return $this->render('piece/index.html.twig', [
            'pieces' => $pieces->findAvecInterventions(),
            'piecesJamaisUtilisees' => $statistiques->piecesJamaisUtilisees(),
        ]);
    }

    #[Route('/pieces/{id}', name: 'pieces_show', requirements: ['id' => '\d+'])]
    public function show(int $id, PieceRepository $pieces): Response
    {
        $piece = $pieces->findUneAvecInterventionsEtMachines($id);

        if ($piece === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('piece/show.html.twig', [
            'piece' => $piece,
        ]);
    }
}