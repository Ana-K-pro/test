<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'Bienvenue sur votre projet Symfony !',
            'status' => 'Server running successfully',
            'database' => 'MySQL configured',
            'login_url' => 'http://localhost:8000/login',
            'admin_url' => 'http://localhost:8000/admin',
        ]);
    }
}
