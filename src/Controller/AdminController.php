<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(Connection $connection): Response
    {
        $html = '<h1>Administration Base de Données</h1>';

        try {
            // Test de connexion
            $connection->connect();
            $html .= '<div style="color: green;">✅ Connexion base de données réussie!</div>';

            // Informations sur la base
            $databasePlatform = $connection->getDatabasePlatform()->getName();
            $html .= "<p><strong>Type de base:</strong> {$databasePlatform}</p>";

            // Lister les tables si possible
            try {
                $tables = $connection->getSchemaManager()->listTables();
                $html .= '<h2>Tables disponibles:</h2><ul>';
                foreach ($tables as $table) {
                    $html .= '<li>' . $table->getName() . '</li>';
                }
                $html .= '</ul>';

                if (empty($tables)) {
                    $html .= '<p><em>Aucune table trouvée. Créez d\'abord vos entités!</em></p>';
                }

            } catch (\Exception $e) {
                $html .= '<p>Impossible de lister les tables: ' . $e->getMessage() . '</p>';
            }

            // Liens utiles
            $html .= '<h2>Actions disponibles:</h2>';
            $html .= '<ul>';
            $html .= '<li><a href="/admin/users">Voir les utilisateurs</a></li>';
            $html .= '<li><a href="/login">Page de connexion</a></li>';
            $html .= '<li><a href="/">← Retour à l\'accueil</a></li>';
            $html .= '</ul>';

        } catch (\Exception $e) {
            $html .= '<div style="color: red;">❌ Erreur de connexion: ' . $e->getMessage() . '</div>';
        }

        return new Response($html);
    }

    #[Route('/admin/create-user', name: 'app_admin_create_user')]
    public function createUser(): Response
    {
        $html = '<h1>Créer l\'entité User</h1>';
        $html .= '<p>Exécutez cette commande dans votre terminal:</p>';
        $html .= '<code style="background: #f0f0f0; padding: 10px; display: block;">php bin/console make:entity User</code>';
        $html .= '<p>Puis pour créer les tables:</p>';
        $html .= '<code style="background: #f0f0f0; padding: 10px; display: block;">php bin/console doctrine:migrations:diff<br>php bin/console doctrine:migrations:migrate</code>';
        $html .= '<br><a href="/admin">← Retour à l\'admin</a>';

        return new Response($html);
    }

    #[Route('/admin/users', name: 'app_admin_users')]
    public function users(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();

        $html = '<h1>Liste des utilisateurs</h1>';
        $html .= '<div style="font-family: Arial, sans-serif; margin: 20px;">';

        if (empty($users)) {
            $html .= '<p><em>Aucun utilisateur trouvé.</em></p>';
        } else {
            $html .= '<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">';
            $html .= '<thead style="background-color: #f0f0f0;">';
            $html .= '<tr><th>ID</th><th>Email</th><th>Nom complet</th><th>Rôles</th></tr>';
            $html .= '</thead><tbody>';

            foreach ($users as $user) {
                $html .= '<tr>';
                $html .= '<td>' . $user->getId() . '</td>';
                $html .= '<td>' . htmlspecialchars($user->getEmail()) . '</td>';
                $html .= '<td>' . htmlspecialchars($user->getFullName()) . '</td>';
                $html .= '<td>' . implode(', ', $user->getRoles()) . '</td>';
                $html .= '</tr>';
            }

            $html .= '</tbody></table>';
        }

        $html .= '<br><a href="/admin">← Retour à l\'admin</a>';
        $html .= '</div>';

        return new Response($html);
    }
}
