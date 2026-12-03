<?php
/*
 * VUE PUBLIQUE : formulaire de réservation d'un vélo.
 * Variables reçues du contrôleur (PublicController::reserve) :
 *   $bike (le vélo), $periodes (dates déjà prises), $erreurs (liste de messages), $valeurs (champs déjà saisis).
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
    <title>Réserver un vélo - Location de vélos</title>
</head>
<body>
<?php require __DIR__ . '/../layouts/public_menu.php'; ?>
<h1>Réserver le vélo <?= htmlspecialchars($bike['registration_number'], ENT_QUOTES, 'UTF-8') ?></h1>

<?php if (!empty($bike['photo'])): ?>
    <img src="public/assets/img/bikes/<?= rawurlencode($bike['photo']) ?>"
         alt="Vélo <?= htmlspecialchars($bike['registration_number'], ENT_QUOTES, 'UTF-8') ?>"
         width="300">
<?php endif; ?>

<?php /* Dates déjà prises : aide le citoyen à choisir une période libre. */ ?>
<?php if ($periodes): ?>
    <h2>Déjà réservé</h2>
    <ul>
        <?php foreach ($periodes as $p): ?>
            <li>
                du <?= htmlspecialchars(date('d/m/Y', strtotime($p['start_date'])), ENT_QUOTES, 'UTF-8') ?>
                au <?= htmlspecialchars(date('d/m/Y', strtotime($p['end_date'])), ENT_QUOTES, 'UTF-8') ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if ($erreurs): ?>
    <div role="alert">
        <ul>
            <?php foreach ($erreurs as $e): ?>
                <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="index.php?page=reserve">
    <!-- Champ caché : renvoie l'id du vélo au contrôleur avec le formulaire. -->
    <input type="hidden" name="bike_id" value="<?= (int) $bike['bike_id'] ?>">

    <label for="name">Nom et prénom</label>
    <input type="text" id="name" name="name" maxlength="255" required
           value="<?= htmlspecialchars($valeurs['name'], ENT_QUOTES, 'UTF-8') ?>">

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="255" required
           value="<?= htmlspecialchars($valeurs['email'], ENT_QUOTES, 'UTF-8') ?>">

    <!-- min = aujourd'hui : le navigateur bloque les dates passées (le contrôleur revérifie quand même). -->
    <label for="start_date">Du</label>
    <input type="date" id="start_date" name="start_date" required min="<?= date('Y-m-d') ?>"
           value="<?= htmlspecialchars($valeurs['start_date'], ENT_QUOTES, 'UTF-8') ?>">

    <label for="end_date">Au</label>
    <input type="date" id="end_date" name="end_date" required min="<?= date('Y-m-d') ?>"
           value="<?= htmlspecialchars($valeurs['end_date'], ENT_QUOTES, 'UTF-8') ?>">

    <button type="submit">Envoyer ma demande</button>
</form>

<p><a href="index.php">Retour aux vélos</a></p>
</body>
</html>
