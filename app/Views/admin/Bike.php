<?php
/*
 * VUE : gestion des vélos (formulaire d'ajout + liste).
 * Variables reçues du contrôleur (BikeController::index) : $erreur, $bikes (tableau de vélos).
 *
 * Rappel sécurité : tout texte venant de la base ou de l'utilisateur passe par htmlspecialchars()
 * avant d'être affiché, pour empêcher l'injection de code HTML/JavaScript (faille XSS).
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des vélos - Location de vélos</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../layouts/menu.php'; ?>
<main class="container">
    <div class="page-intro">
        <h1>Vélos</h1>
        <p>Ajoute et consulte les vélos de la flotte.</p>
    </div>

    <?php if ($erreur !== ''): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <section class="panel">
        <h2>Enregistrer un vélo</h2>
        <!-- enctype="multipart/form-data" est OBLIGATOIRE pour envoyer un fichier (la photo). -->
        <form class="form-grid" method="post" action="index.php?page=bikes" enctype="multipart/form-data">
            <div class="form-group">
                <label for="registration_number">Numéro d'immatriculation</label>
                <input id="registration_number" name="registration_number" required>
            </div>
            <div class="form-group">
                <label for="photo">Photo (JPG, PNG ou WEBP, 5 Mo maximum)</label>
                <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="form-group form-group-full">
                <label><input type="checkbox" name="availability" checked> Disponible</label>
            </div>
            <div class="form-group form-group-full">
                <button type="submit">Enregistrer le vélo</button>
            </div>
        </form>
    </section>

    <section>
        <h2>Liste des vélos</h2>
        <div class="table-wrapper">
            <table>
                <caption>Vélos enregistrés</caption>
                <thead>
                    <tr><th>Photo</th><th>Immatriculation</th><th>Disponibilité</th></tr>
                </thead>
                <tbody>
                    <?php if ($bikes === []): ?>
                        <tr><td colspan="3">Aucun vélo enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bikes as $b): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($b['photo'])): ?>
                                        <?php /* rawurlencode : sécurise le nom du fichier dans une URL. */ ?>
                                        <img class="table-image" src="public/assets/img/bikes/<?= rawurlencode($b['photo']) ?>" alt="Vélo <?= htmlspecialchars($b['registration_number'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?php else: ?>
                                        Aucune photo
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($b['registration_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $b['availability'] ? 'Disponible' : 'Indisponible' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>