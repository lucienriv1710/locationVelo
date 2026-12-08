<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helper\Auth;
use App\Models\BikeRepository;
use App\Models\ReservationRepository;

/** Contrôleur des réservations : formulaire public et traitement (employés). */
class ReservationControllers
{
    /** Réservation : formulaire (GET) et enregistrement (POST). */
    public function reserve(): void
    {
        // Id du vélo : dans l'URL (GET) ou le formulaire (POST).
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $source = INPUT_POST;
        } else {
            $source = INPUT_GET;
        }
        $bikeId = filter_input($source, 'bike_id', FILTER_VALIDATE_INT);
        // Objet Bike ou null.
        if ($bikeId !== false && $bikeId !== null && $bikeId > 0) {
            $bike = (new BikeRepository())->findAvailable($bikeId);
        } else {
            $bike = null;
        }

        // Vélo introuvable ou indisponible : 404.
        if ($bike === null) {
            (new BikeControllers())->pageErreur('Ce vélo n’existe pas ou n’est pas disponible.');
            return;
        }

        $reservationModel = new ReservationRepository();
        // Liste de toutes les erreurs.
        $erreurs = [];
        // Valeurs saisies, réaffichées en cas d'erreur.
        $valeurs = ['name' => '', 'email' => '', 'start_date' => '', 'end_date' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Champs du formulaire, sans espaces autour.
            foreach (array_keys($valeurs) as $champ) {
                $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
            }

            if ($valeurs['name'] === '' || mb_strlen($valeurs['name']) > 255) {
                $erreurs[] = 'Le nom est obligatoire (255 caractères maximum).';
            }
            if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false || strlen($valeurs['email']) > 255) {
                $erreurs[] = 'L’adresse e-mail est invalide.';
            }

            // Date AAAA-MM-JJ ; « ! » met l'heure à 00:00.
            $debut = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['start_date']);
            $fin = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['end_date']);
            $aujourdhui = new \DateTimeImmutable('today');

            // Refuse les dates impossibles (ex. 31/02).
            if ($debut === false || $debut->format('Y-m-d') !== $valeurs['start_date']) {
                $erreurs[] = 'La date de début est invalide.';
            } elseif ($debut < $aujourdhui) {
                $erreurs[] = 'La date de début ne peut pas être dans le passé.';
            }
            if ($fin === false || $fin->format('Y-m-d') !== $valeurs['end_date']) {
                $erreurs[] = 'La date de fin est invalide.';
            } elseif ($debut !== false && $fin < $debut) {
                $erreurs[] = 'La date de fin doit être le même jour ou après la date de début.';
            }

            if ($erreurs === []) {
                // Journées entières : de 00:00 à 23:59.
                $resNum = $reservationModel->createIfFree(
                    $bike->getBikeId(),
                    $valeurs['name'],
                    $valeurs['email'],
                    $debut->format('Y-m-d 00:00:00'),
                    $fin->format('Y-m-d 23:59:59')
                );

                // null = dates déjà prises.
                if ($resNum === null) {
                    $erreurs[] = 'Ce vélo est déjà réservé sur tout ou partie de cette période. Choisis d’autres dates.';
                } else {
                    // Numéro en session : seul ce citoyen voit sa confirmation.
                    $_SESSION['last_reservation'] = $resNum;
                    // Redirection : recharger ne recrée pas la réservation.
                    header('Location: index.php?url=confirmation');
                    exit;
                }
            }
        }

        // Affiche le formulaire (avec les dates déjà prises).
        render('reservation/form', [
            'title' => 'Réserver un vélo',
            'bike' => $bike,
            'periodes' => $reservationModel->bookedPeriods($bike->getBikeId()),
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ]);
    }

    /** Confirmation après une réservation. */
    public function confirmation(): void
    {
        $resNum = $_SESSION['last_reservation'] ?? null;
        if (is_string($resNum)) {
            $reservation = (new ReservationRepository())->findByNumber($resNum);
        } else {
            $reservation = null;
        }

        // Pas de réservation en session : retour à l'accueil.
        if ($reservation === null) {
            header('Location: index.php');
            exit;
        }

        render('reservation/confirmation', ['title' => 'Demande envoyée', 'reservation' => $reservation]);
    }

    /** url=reservations : en attente + historique. */
    public function index(): void
    {
        Auth::requireLogin();

        // Listes d'objets Reservation.
        $model = new ReservationRepository();
        render('reservation/liste', [
            'title' => 'Réservations',
            'reservations' => $model->pending(),
            'traitees' => $model->processed(),
        ]);
    }

    /** url=reservation_process (POST) : valider ou refuser. */
    public function process(): void
    {
        Auth::requireLogin();
        // Modification = POST uniquement.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(400);
            exit('Requête invalide');
        }

        // Bouton cliqué → statut.
        $statuts = ['accept' => 'accepted', 'reject' => 'rejected'];
        $decision = $_POST['decision'] ?? '';
        $id = filter_input(INPUT_POST, 'res_id', FILTER_VALIDATE_INT);

        // Refuse les données invalides.
        if (!is_string($decision) || !isset($statuts[$decision]) || $id === false || $id === null || $id < 1) {
            http_response_code(400);
            exit('Données de réservation invalides');
        }

        // Retient l'employé qui traite.
        (new ReservationRepository())->setStatus($id, $statuts[$decision], (int) $_SESSION['user']['id']);
        header('Location: index.php?url=reservations');
        exit;
    }

    /** url=reservation_delete (admin, POST). */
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

        (new ReservationRepository())->delete($id);
        header('Location: index.php?url=reservations');
        exit;
    }
}
