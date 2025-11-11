<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    #[\IsGranted('ROLE_USER')]
    public function index(): Response
    {
        return new Response($this->renderView('dashboard/index.html.twig', [
            'controller_name' => 'DashboardController',
        ]));
    }

    
}
