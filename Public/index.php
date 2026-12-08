<?php
/* Point d'entrée unique : toutes les pages passent par index.php?url=xxx. */

declare(strict_types=1);

// Chargement automatique des classes (Composer) et des fonctions render() / hydrate().
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Helper/functions.php';

use App\Controllers\AuthControllers;
use App\Controllers\BikeControllers;
use App\Controllers\ReservationControllers;
use App\Controllers\UserControllers;

// Démarre la session ($_SESSION).
session_start();

// Page demandée (accueil par défaut).
$url = $_GET['url'] ?? 'accueil';

$authControllers = new AuthControllers();
$bikeControllers = new BikeControllers();
$reservationControllers = new ReservationControllers();
$userControllers = new UserControllers();

// Routeur : une url = une méthode de contrôleur.
match ($url) {
    // Interface publique
    'accueil' => $bikeControllers->accueil(),
    'reserve' => $reservationControllers->reserve(),
    'confirmation' => $reservationControllers->confirmation(),

    // Tableau de bord employés
    'login' => $authControllers->login(),
    'logout' => $authControllers->logout(),
    'users' => $userControllers->index(),
    'user_delete' => $userControllers->delete(),
    'bikes' => $bikeControllers->index(),
    'reservations' => $reservationControllers->index(),
    'reservation_process' => $reservationControllers->process(),
    'reservation_delete' => $reservationControllers->delete(),

    // Page inconnue : erreur 404.
    default => $bikeControllers->pageErreur(),
};
