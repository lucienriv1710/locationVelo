<?php
/*
 * index.php — POINT D'ENTRÉE UNIQUE de l'application (aussi appelé « front controller »).
 *
 * Toutes les pages passent par ce fichier : index.php?page=xxx
 * 1. On démarre la session (pour savoir qui est connecté, garder le n° de réservation…).
 * 2. On charge toutes les classes dont on a besoin.
 * 3. On regarde le paramètre « page » de l'URL et on appelle le bon contrôleur (le « routeur »).
 */

// Les « use » permettent d'écrire « new AuthController() » au lieu du nom complet
// « new App\Controllers\AuthController() ».
use App\Controllers\AuthController;
use App\Controllers\BikeController;
use App\Controllers\PublicController;
use App\Controllers\ReservationController;
use App\Controllers\UserController;

// Démarre (ou reprend) la session PHP : donne accès au tableau $_SESSION.
session_start();

// Chargement manuel des classes (on pourrait aussi utiliser vendor/autoload.php de Composer).
require_once __DIR__ . '/app/Database/Database.php';
require_once __DIR__ . '/app/Core/Auth.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Models/Bike.php';
require_once __DIR__ . '/app/Models/Reservation.php';
require_once __DIR__ . '/app/Controllers/AuthController.php';
require_once __DIR__ . '/app/Controllers/BikeController.php';
require_once __DIR__ . '/app/Controllers/ReservationController.php';
require_once __DIR__ . '/app/Controllers/UserController.php';
require_once __DIR__ . '/app/Controllers/PublicController.php';

// Page demandée dans l'URL. Si aucune page n'est précisée, on affiche l'accueil public.
$page = $_GET['page'] ?? 'home';

// LE ROUTEUR : à chaque valeur de « page » correspond une méthode d'un contrôleur.
switch ($page) {
    // ----- Interface publique (citoyens, sans compte) -----
    case 'home':
        $controller = new PublicController();
        $controller->home();
        break;

    case 'reserve':
        $controller = new PublicController();
        $controller->reserve();
        break;

    case 'confirmation':
        $controller = new PublicController();
        $controller->confirmation();
        break;

    // ----- Tableau de bord employés (connexion obligatoire, vérifiée dans chaque contrôleur) -----
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'users':
        $controller = new UserController();
        $controller->index();
        break;

    case 'user_delete':
        $controller = new UserController();
        $controller->delete();
        break;

    case 'bikes':
        $controller = new BikeController();
        $controller->index();
        break;

    case 'reservations':
        $controller = new ReservationController();
        $controller->index();
        break;

    case 'reservation_process':
        $controller = new ReservationController();
        $controller->process();
        break;

    case 'reservation_delete':
        $controller = new ReservationController();
        $controller->delete();
        break;

    // Page inconnue : on renvoie le code HTTP 404 (« non trouvé »).
    default:
        http_response_code(404);
        echo 'Page introuvable';
        break;
}
