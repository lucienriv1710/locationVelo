<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Helper\Auth;
use App\Models\BikeRepository;

/** Contrôleur des vélos : accueil public, gestion (employés) et page 404. */
class BikeControllers
{
    /** url=accueil : vélos disponibles. */
    public function accueil(): void
    {
        render('bike/accueil', [
            'title' => 'Vélos disponibles',
            'bikes' => (new BikeRepository())->findAllAvailable(),
        ]);
    }

    /** url=bikes : liste des vélos et ajout d'un vélo. */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new BikeRepository();
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Champs du formulaire.
            $registrationNumber = trim($_POST['registration_number'] ?? '');
            $disponible = isset($_POST['availability']); // case cochée = true
            $photo = null;

            // 1. Immatriculation obligatoire, 50 caractères max, unique.
            if ($registrationNumber === '') {
                $erreur = 'Le numéro d’immatriculation est obligatoire';
            } elseif (strlen($registrationNumber) > 50) {
                $erreur = 'Le numéro d’immatriculation fait 50 caractères maximum';
            } elseif ($model->exists($registrationNumber)) {
                $erreur = 'Ce numéro d’immatriculation est déjà utilisé';
            }

            // 2. Photo (facultative) : seulement si un fichier a été envoyé.
            if ($erreur === '' && isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                $fichier = $_FILES['photo'];
                $typesAcceptes = [
                    IMAGETYPE_JPEG => 'jpg',
                    IMAGETYPE_PNG => 'png',
                    IMAGETYPE_WEBP => 'webp',
                ];

                if ($fichier['error'] !== UPLOAD_ERR_OK || $fichier['size'] > 5 * 1024 * 1024) {
                    $erreur = 'La photo est invalide ou dépasse 5 Mo';
                } else {
                    // Détecte le format réel de l'image à partir de son contenu.
                    $imageInfo = getimagesize($fichier['tmp_name']);
                    $type = $imageInfo[2] ?? null;

                    if ($type === null || !isset($typesAcceptes[$type])) {
                        $erreur = 'La photo doit être au format JPG, PNG ou WEBP';
                    } else {
                        // Nouveau nom unique, puis déplacement dans le dossier des photos.
                        $photo = uniqid('velo_') . '.' . $typesAcceptes[$type];
                        move_uploaded_file($fichier['tmp_name'], __DIR__ . '/../../Public/assets/img/bikes/' . $photo);
                    }
                }
            }

            // 3. Pas d'erreur : on enregistre et on recharge la page.
            if ($erreur === '') {
                $model->insert($registrationNumber, $disponible, $photo);
                header('Location: index.php?url=bikes');
                exit;
            }
        }

        render('bike/liste', [
            'title' => 'Gestion des vélos',
            'bikes' => $model->findAll(),
            'erreur' => $erreur,
        ]);
    }

    /** Page introuvable (404). */
    public function pageErreur(string $message = 'Cette page n’existe pas.'): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Page non trouvée', 'message' => $message]);
    }
}
