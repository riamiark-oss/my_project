<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('pages/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/service', name: 'app_service')]
    public function service(): Response
    {
        return $this->render('pages/service.html.twig');
    }

    // vehicule
    #[Route('/vehiculePage', name: 'app_vehicule')]
    public function vehicule(): Response
    {
        return $this->render('pages/vehiculePage.html.twig');
    }

    // Suivi
    #[Route('/suivi', name: 'app_suivi')]
    public function suivre(): Response
    {
        return $this->render('pages/suivi.html.twig');
    }

    // statistique
    #[Route('/statistique', name: 'app_statistique')]
    public function statistique(): Response
    {
        return $this->render('pages/statistique.html.twig');
    }

    #[Route('/apropos', name: 'app_a_propos')]
    public function apropos(): Response
    {
        return $this->render('pages/apropos.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('pages/contact.html.twig');
    }

    // 1. Pejy ho an'ny Connexion (Login)
    #[Route('/connexion', name: 'app_login')]
    public function login(): Response
    {
        return $this->render('pages/login.html.twig');
    }

    // 2. Pejy ho an'ny Inscription (Register)
    #[Route('/inscription', name: 'app_register')]
    public function register(): Response
    {
        return $this->render('pages/register.html.twig');
    }
}
