<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;

/**
 * CONTRÔLEUR de connexion / déconnexion des employés.
 *
 * Rôle d'un contrôleur dans le MVC : recevoir la requête (GET ou POST), vérifier les données,
 * demander au modèle de lire ou d'écrire en base, puis afficher la bonne vue.
 */
class AuthController
{
    /**
     * page=login
     * GET  : affiche le formulaire de connexion.
     * POST : vérifie l'identifiant et le mot de passe.
     */
    public function login(): void
    {
        $erreur = '';
        $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

        if ($isPost) {
            // « ?? '' » : valeur par défaut si le champ n'a pas été envoyé.
            $login = trim((string) ($_POST['login'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $user = $login !== '' ? (new User())->findByLogin($login) : false;

            // password_verify compare le mot de passe tapé avec le hash enregistré en base.
            if ($user && password_verify($password, (string) $user['password'])) {
                // Nouvel identifiant de session après connexion : protège contre le vol de session.
                session_regenerate_id(true);
                // On garde en session ce dont on a besoin pour savoir qui est connecté.
                $_SESSION['user'] = [
                    'id' => (int) $user['user_id'],
                    'nom' => $user['firstname'],
                    'role' => $user['role'],
                ];
                header('Location: index.php?page=reservations');
                exit;
            }
            // Même message que l'identifiant ou le mot de passe soit faux :
            // on ne révèle pas aux pirates quels identifiants existent.
            $erreur = 'Identifiant ou mot de passe incorrect';
        }

        // Affiche la vue ; elle peut utiliser la variable $erreur définie ci-dessus.
        require __DIR__ . '/../Views/admin/Login.php';
    }

    /**
     * page=logout (POST uniquement)
     * Déconnecte l'employé en vidant et détruisant complètement la session.
     */
    public function logout()
    {
        // En POST uniquement : un simple lien ou une image piégée ne peut pas déconnecter quelqu'un.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Requête invalide');
        }

        // 1. On vide les données de session.
        $_SESSION = [];
        // 2. On supprime le cookie de session du navigateur (date d'expiration dans le passé).
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        // 3. On détruit la session côté serveur.
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
