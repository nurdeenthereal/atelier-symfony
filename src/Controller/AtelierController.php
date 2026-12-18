<?php

namespace App\Controller;

use App\Service\StatistiquesAtelier;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AtelierController extends AbstractController
{
    #[Route('/atelier', name: 'atelier')]
    public function index(StatistiquesAtelier $statistiques): Response
    {
        return $this->render('atelier/index.html.twig', [
            'interventionsOuvertes' => $statistiques->interventionsOuvertes(),
            'piecesJamaisUtilisees' => $statistiques->piecesJamaisUtilisees(),
        ]);
    }
}