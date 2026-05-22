<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReservationVeloController extends AbstractController
{
    #[Route('/reservation/velo', name: 'app_reservation_velo')]
    public function index(): Response
    {
        return $this->render('reservation_velo/index.html.twig', [
            'controller_name' => 'ReservationVeloController',
        ]);
    }
}
