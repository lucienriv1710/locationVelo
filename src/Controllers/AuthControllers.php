<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserRepository;

class AuthControllers
{
    public function login(): void
    {
        $erreur = '';
        $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

        if ($isPost) {
            $login = trim((string) ($_POST['login'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            if ($login !== '') {
                $user = (new UserRepository())->findByLogin($login);
            } else {
                $user = null;
            }

            if ($user !== null && password_verify($password, (string) $user->getPassword())) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $user->getUserId(),
                    'nom' => $user->getFirstname(),
                    'role' => $user->getRole(),
                ];
                header('Location: index.php?url=reservations');
                exit;
            }
            $erreur = 'Identifiant ou mot de passe incorrect';
        }

        // Affiche la vue.
        render('auth/login', ['title' => 'Connexion', 'erreur' => $erreur]);
    }

    /** url=logout (POST) : détruit la session. */
    public function logout()
    {
        // POST uniquement (pas de déconnexion par simple lien).
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Requête invalide');
        }

        // 1. Vide la session.
        $_SESSION = [];
        // 2. Supprime le cookie.
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, 
            $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        // 3. Détruit la session.
        session_destroy();
        header('Location: index.php?url=login');
        exit;
    }
}
