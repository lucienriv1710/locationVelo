<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Reservation;

/**
 * CONTRÔLEUR de traitement des réservations (tableau de bord employés).
 * Les réservations sont créées par les citoyens dans PublicController.
 */
class ReservationController
{
    /** page=reservations (employé connecté) : demandes en attente + historique des demandes traitées. */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new Reservation();
        $reservations = $model->pending();
        $traitees = $model->processed();
        require __DIR__ . '/../Views/admin/Reservation.php';
    }

    /**
     * page=reservation_process (employé connecté, POST)
     * Valide ou refuse une demande selon le bouton cliqué (« decision »).
     */
    public function process(): void
    {
        Auth::requireLogin();
        // Une action qui modifie des données doit passer par POST, jamais par un simple lien.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            exit('Requête invalide');
        }

        // Valeur du bouton dans le formulaire → statut enregistré en base.
        $statuts = ['accept' => 'accepted', 'reject' => 'rejected'];
        $decision = $_POST['decision'] ?? '';
        $id = filter_input(INPUT_POST, 'res_id', FILTER_VALIDATE_INT);

        // On refuse tout ce qui n'est pas prévu (décision inconnue, id absent ou invalide).
        if (!is_string($decision) || !isset($statuts[$decision]) || $id === false || $id === null || $id < 1) {
            http_response_code(400);
            exit('Données de réservation invalides');
        }

        // On enregistre aussi l'id de l'employé connecté (colonne processed_by).
        (new Reservation())->setStatus($id, $statuts[$decision], (int) $_SESSION['user']['id']);
        header('Location: index.php?page=reservations');
        exit;
    }

    /** page=reservation_delete (admin, POST) : supprime une réservation. */
    public function delete(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            exit('Requête invalide');
        }

        $id = filter_input(INPUT_POST, 'res_id', FILTER_VALIDATE_INT);
        if ($id === false || $id === null || $id < 1) {
            http_response_code(400);
            exit('Identifiant de réservation invalide');
        }

        (new Reservation())->delete($id);
        header('Location: index.php?page=reservations');
        exit;
    }
}
