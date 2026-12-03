<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;

/**
 * CONTRÔLEUR de gestion des comptes employés.
 */
class UserController
{
    /**
     * page=users (employé connecté)
     * GET  : liste des comptes + formulaire de création.
     * POST : création d'un compte. Seul un admin peut choisir le rôle « admin ».
     */
    public function index()
    {
        Auth::requireLogin();

        $model = new User();
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération des champs du formulaire (trim enlève les espaces au début et à la fin).
            $firstname = trim((string) ($_POST['firstname'] ?? ''));
            $lastname = trim((string) ($_POST['lastname'] ?? ''));
            $login = trim((string) ($_POST['login'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $requestedRole = $_POST['role'] ?? 'employee';

            // Vérifications, de la plus simple à la plus coûteuse (celle qui interroge la base).
            // On s'arrête à la première erreur trouvée.
            if ($firstname === '' || $lastname === '' || $login === '') {
                $erreur = 'Tous les champs d’identité sont obligatoires';
            } elseif (strlen($firstname) > 255 || strlen($lastname) > 255 || strlen($login) > 100) {
                // Mêmes limites que les colonnes VARCHAR de la table users.
                $erreur = 'Un des champs dépasse la longueur autorisée';
            } elseif ($model->findByLogin($login)) {
                $erreur = 'Cet identifiant existe déjà';
            } elseif (strlen($password) < 8) {
                $erreur = 'Mot de passe : 8 caractères minimum';
            } elseif (Auth::isAdmin() && !in_array($requestedRole, ['admin', 'employee'], true)) {
                $erreur = 'Rôle invalide';
            } else {
                // Un simple employé ne peut créer que des employés, même s'il trafique le formulaire.
                $role = Auth::isAdmin() ? $requestedRole : 'employee';
                $model->create($firstname, $lastname, $login, $password, $role);
                // Redirection après un POST réussi (« Post/Redirect/Get ») :
                // recharger la page ne renverra pas le formulaire une deuxième fois.
                header('Location: index.php?page=users');
                exit;
            }
        }

        $users = $model->all();
        require __DIR__ . '/../Views/admin/Users.php';
    }

    /**
     * page=user_delete (admin, POST)
     * Supprime un compte, sauf le sien.
     */
    public function delete()
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            exit('Requête invalide');
        }

        // filter_input vérifie que user_id est bien un nombre entier (sinon false ou null).
        $id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id < 1) {
            http_response_code(400);
            exit('Identifiant utilisateur invalide');
        }
        // Un admin ne peut pas supprimer son propre compte (il se retrouverait bloqué dehors).
        if ($id === (int) $_SESSION['user']['id']) {
            http_response_code(400);
            exit('Vous ne pouvez pas supprimer votre propre compte');
        }

        (new User())->delete($id);
        header('Location: index.php?page=users');
        exit;
    }
}
