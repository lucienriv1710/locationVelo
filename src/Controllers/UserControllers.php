<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helper\Auth;
use App\Models\UserRepository;

/** Contrôleur des comptes employés. */
class UserControllers
{
    /** url=users : liste (GET) et création (POST). */
    public function index()
    {
        Auth::requireLogin();

        $model = new UserRepository();
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Champs du formulaire.
            $firstname = trim((string) ($_POST['firstname'] ?? ''));
            $lastname = trim((string) ($_POST['lastname'] ?? ''));
            $login = trim((string) ($_POST['login'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $requestedRole = $_POST['role'] ?? 'employee';

            // Vérifications : on s'arrête à la première erreur.
            if ($firstname === '' || $lastname === '' || $login === '') {
                $erreur = 'Tous les champs d’identité sont obligatoires';
            } elseif (strlen($firstname) > 255 || strlen($lastname) > 255 || strlen($login) > 100) {
                // Limites des colonnes SQL.
                $erreur = 'Un des champs dépasse la longueur autorisée';
            } elseif ($model->findByLogin($login) !== null) {
                $erreur = 'Cet identifiant existe déjà';
            } elseif (strlen($password) < 8) {
                $erreur = 'Mot de passe : 8 caractères minimum';
            } elseif (Auth::isAdmin() && !in_array($requestedRole, ['admin', 'employee'], true)) {
                $erreur = 'Rôle invalide';
            } else {
                // Seul un admin choisit le rôle.
                if (Auth::isAdmin()) {
                    $role = $requestedRole;
                } else {
                    $role = 'employee';
                }
                $model->insert($firstname, $lastname, $login, $password, $role);
                // Redirection : recharger ne renvoie pas le formulaire.
                header('Location: index.php?url=users');
                exit;
            }
        }

        // Tableau d'objets User.
        render('user/liste', [
            'title' => 'Gestion des comptes',
            'users' => $model->findAll(),
            'erreur' => $erreur,
        ]);
    }

    /** url=user_delete (admin, POST) : pas son propre compte. */
    public function delete()
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            exit('Requête invalide');
        }

        // user_id doit être un entier.
        $id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id < 1) {
            http_response_code(400);
            exit('Identifiant utilisateur invalide');
        }
        // Interdit de supprimer son propre compte.
        if ($id === (int) $_SESSION['user']['id']) {
            http_response_code(400);
            exit('Vous ne pouvez pas supprimer votre propre compte');
        }

        (new UserRepository())->delete($id);
        header('Location: index.php?url=users');
        exit;
    }
}
