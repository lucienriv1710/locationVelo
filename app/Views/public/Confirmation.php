<?php
/*
 * VUE PUBLIQUE : confirmation après une demande de réservation.
 * Variable reçue du contrôleur (PublicController::confirmation) : $reservation.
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
    <title>Demande envoyée - Location de vélos</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../layouts/public_menu.php'; ?>
<main class="container">
    <section class="panel">
        <div class="page-intro">
            <h1>Demande envoyée</h1>
            <p>Ta demande de réservation a bien été enregistrée.</p>
        </div>

        <p>
            Ton numéro de réservation :
            <strong class="reservation-number"><?= htmlspecialchars($reservation['res_num'], ENT_QUOTES, 'UTF-8') ?></strong>
        </p>
        <p class="muted">Garde-le précieusement : il identifie ta demande auprès des employés.</p>

        <?php /* Traduction du statut stocké en base (anglais) vers un texte lisible. */ ?>
        <?php $statuts = ['pending' => 'En attente de validation', 'accepted' => 'Acceptée', 'rejected' => 'Refusée']; ?>
        <dl class="details-list">
            <dt>Vélo</dt>
            <dd><?= htmlspecialchars($reservation['registration_number'], ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Du</dt>
            <dd><?= htmlspecialchars(date('d/m/Y', strtotime($reservation['start_date'])), ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Au</dt>
            <dd><?= htmlspecialchars(date('d/m/Y', strtotime($reservation['end_date'])), ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Au nom de</dt>
            <dd><?= htmlspecialchars($reservation['citizen_name'], ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars($reservation['citizen_email'], ENT_QUOTES, 'UTF-8') ?>)</dd>
            <dt>Statut</dt>
            <dd><?= htmlspecialchars($statuts[$reservation['status']] ?? $reservation['status'], ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>

        <a class="btn" href="index.php">Retour aux vélos</a>
    </section>
</main>
</body>
</html>
