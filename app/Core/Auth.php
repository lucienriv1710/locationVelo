<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Outils d'authentification (qui est connecté ? a-t-il le droit ?).
 *
 * Toutes les méthodes sont « static » : on les appelle sans créer d'objet,
 * par exemple Auth::requireLogin().
 *
 * Quand un employé se connecte, AuthController range ses infos dans la session :
 * $_SESSION['user'] = ['id' => ..., 'nom' => ..., 'role' => 'admin' ou 'employee']
 */
final class Auth
{
    /** Vrai si un employé est connecté. */
    public static function isAuthenticated(): bool
    {
        return isset($_SESSION['user']['id'], $_SESSION['user']['role']);
    }

    /** Vrai si la personne connectée est administrateur. */
    public static function isAdmin(): bool
    {
        return self::isAuthenticated() && $_SESSION['user']['role'] === 'admin';
    }

    /**
     * À appeler au début d'une page réservée aux employés :
     * si personne n'est connecté, on redirige vers la page de connexion.
     */
    public static function requireLogin()
    {
        if (!self::isAuthenticated()) {
            header('Location: index.php?page=login');
            exit; // Important : on arrête le script, sinon la suite de la page s'exécuterait quand même.
        }
    }

    /**
     * À appeler au début d'une action réservée aux administrateurs.
     * Pas connecté → page de connexion. Connecté mais pas admin → erreur 403 (« interdit »).
     */
    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Accès refusé');
        }
    }

}
