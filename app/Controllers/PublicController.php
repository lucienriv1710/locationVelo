<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Bike;
use App\Models\Reservation;

/**
 * Interface publique : les citoyens consultent les vélos et réservent, sans compte.
 */
class PublicController
{
    /** Accueil : liste des vélos disponibles. */
    public function home(): void
    {
        $bikes = (new Bike())->available();
        require __DIR__ . '/../Views/public/Home.php';
    }

    /** Formulaire de réservation d'un vélo (GET) et enregistrement de la demande (POST). */
    public function reserve(): void
    {
        // L'id du vélo arrive dans l'URL (GET, depuis l'accueil)
        // ou dans un champ caché du formulaire (POST, à l'envoi de la demande).
        $bikeId = filter_input(
            $_SERVER['REQUEST_METHOD'] === 'POST' ? INPUT_POST : INPUT_GET,
            'bike_id',
            FILTER_VALIDATE_INT
        );
        $bike = ($bikeId !== false && $bikeId !== null && $bikeId > 0)
            ? (new Bike())->findAvailable($bikeId)
            : null;

        // Vélo inexistant ou indisponible : on ne laisse pas réserver (404 = « non trouvé »).
        if ($bike === null) {
            http_response_code(404);
            exit('Ce vélo n’existe pas ou n’est pas disponible. <a href="index.php">Retour à l’accueil</a>');
        }

        $reservationModel = new Reservation();
        // Contrairement aux autres contrôleurs, on garde TOUTES les erreurs pour les afficher en liste.
        $erreurs = [];
        // Valeurs saisies : renvoyées à la vue pour que le citoyen n'ait pas à tout retaper en cas d'erreur.
        $valeurs = ['name' => '', 'email' => '', 'start_date' => '', 'end_date' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupère chaque champ du formulaire, sans les espaces autour.
            foreach (array_keys($valeurs) as $champ) {
                $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
            }

            if ($valeurs['name'] === '' || mb_strlen($valeurs['name']) > 255) {
                $erreurs[] = 'Le nom est obligatoire (255 caractères maximum).';
            }
            if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false || strlen($valeurs['email']) > 255) {
                $erreurs[] = 'L’adresse e-mail est invalide.';
            }

            // Les champs <input type="date"> envoient la date au format AAAA-MM-JJ.
            // Le « ! » met l'heure à 00:00:00, pour comparer seulement les jours.
            $debut = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['start_date']);
            $fin = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['end_date']);
            $aujourdhui = new \DateTimeImmutable('today');

            // Le second test refuse les dates qui n'existent pas : PHP transformerait
            // le 31/02 en 03/03 ; si la date relue est différente de la date saisie, elle était fausse.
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
                // Une réservation couvre des journées entières : du début du premier jour à la fin du dernier.
                $resNum = $reservationModel->createIfFree(
                    (int) $bike['bike_id'],
                    $valeurs['name'],
                    $valeurs['email'],
                    $debut->format('Y-m-d 00:00:00'),
                    $fin->format('Y-m-d 23:59:59')
                );

                // null = le modèle a trouvé une réservation qui chevauche ces dates.
                if ($resNum === null) {
                    $erreurs[] = 'Ce vélo est déjà réservé sur tout ou partie de cette période. Choisis d’autres dates.';
                } else {
                    // Seul le citoyen qui vient de réserver peut voir sa confirmation (nom et e-mail).
                    $_SESSION['last_reservation'] = $resNum;
                    // Redirection (Post/Redirect/Get) : recharger la confirmation ne crée pas une 2e réservation.
                    header('Location: index.php?page=confirmation');
                    exit;
                }
            }
        }

        // Premier affichage (GET) ou formulaire avec erreurs : on affiche la page de réservation
        // avec la liste des dates déjà prises pour ce vélo.
        $periodes = $reservationModel->bookedPeriods((int) $bike['bike_id']);
        require __DIR__ . '/../Views/public/Reserve.php';
    }

    /** Confirmation affichée après une demande réussie. */
    public function confirmation(): void
    {
        $resNum = $_SESSION['last_reservation'] ?? null;
        $reservation = is_string($resNum) ? (new Reservation())->findByNumber($resNum) : null;

        // Aucune réservation récente dans cette session (ex. : lien ouvert directement) → retour à l'accueil.
        if ($reservation === null) {
            header('Location: index.php');
            exit;
        }

        require __DIR__ . '/../Views/public/Confirmation.php';
    }
}
