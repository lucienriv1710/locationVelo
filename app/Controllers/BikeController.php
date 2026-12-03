<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Bike;

/**
 * CONTRÔLEUR de gestion des vélos (tableau de bord employés).
 */
class BikeController
{
    /**
     * page=bikes (employé connecté)
     * GET  : liste des vélos + formulaire d'ajout.
     * POST : enregistre un nouveau vélo, avec une photo facultative.
     */
    public function index(): void
    {
        Auth::requireLogin();

        $model = new Bike();
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Vérification de l'immatriculation : obligatoire, 50 caractères max, unique.
            $registrationNumber = trim((string) ($_POST['registration_number'] ?? ''));
            if ($registrationNumber === '' || strlen($registrationNumber) > 50) {
                $erreur = 'Le numéro d’immatriculation est obligatoire (50 caractères maximum)';
            } elseif ($model->exists($registrationNumber)) {
                $erreur = 'Ce numéro d’immatriculation est déjà utilisé';
            }

            // 2. Traitement de la photo (facultative).
            // $_FILES contient les fichiers envoyés. Il faut enctype="multipart/form-data" sur le formulaire.
            $photo = null;
            $upload = $_FILES['photo'] ?? null;
            if (
                $erreur === ''
                && is_array($upload)
                && isset($upload['error'], $upload['size'], $upload['tmp_name'])
                && $upload['error'] !== UPLOAD_ERR_NO_FILE // UPLOAD_ERR_NO_FILE = aucun fichier choisi
            ) {
                // Envoi raté ou fichier trop lourd (5 Mo = 5 × 1024 × 1024 octets).
                if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024) {
                    $erreur = 'La photo est invalide ou dépasse 5 Mo';
                } else {
                    // On lit le VRAI type du fichier dans son contenu, pas dans son nom :
                    // un « virus.php » renommé en « photo.jpg » sera refusé.
                    $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
                    // Types acceptés → extension à donner au fichier.
                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp',
                    ];
                    if (!is_string($mimeType) || !isset($extensions[$mimeType])) {
                        $erreur = 'La photo doit être au format JPG, PNG ou WEBP';
                    } else {
                        // Nom aléatoire : évite d'écraser une autre photo et les noms de fichiers dangereux.
                        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
                        $uploadDirectory = dirname(__DIR__, 2) . '/public/assets/img/bikes';
                        // Crée le dossier s'il n'existe pas encore.
                        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                            throw new \RuntimeException('Impossible de créer le dossier de photos.');
                        }
                        // Déplace le fichier du dossier temporaire de PHP vers notre dossier de photos.
                        if (!move_uploaded_file($upload['tmp_name'], $uploadDirectory . '/' . $filename)) {
                            throw new \RuntimeException('Impossible d’enregistrer la photo envoyée.');
                        }
                        // En base, on ne stocke que le nom du fichier, pas l'image elle-même.
                        $photo = $filename;
                    }
                }
            }

            // 3. Aucune erreur : on enregistre le vélo puis on recharge la page (Post/Redirect/Get).
            if ($erreur === '') {
                // Une case à cocher non cochée n'est pas envoyée du tout : d'où le isset().
                $disponible = isset($_POST['availability']) ? 1 : 0;
                $model->create($registrationNumber, (bool) $disponible, $photo);
                header('Location: index.php?page=bikes');
                exit;
            }
        }

        $bikes = $model->all();
        require __DIR__ . '/../Views/admin/Bike.php';
    }
}
