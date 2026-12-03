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
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../layouts/public_menu.php'; ?>
<main class="container">
    <div class="page-intro">
        <h1>Réserver un vélo</h1>
        <p>Complète le formulaire pour envoyer ta demande.</p>
    </div>

    <section class="panel bike-summary">
        <?php if (!empty($bike['photo'])): ?>
            <img src="public/assets/img/bikes/<?= rawurlencode($bike['photo']) ?>"
                 alt="Vélo <?= htmlspecialchars($bike['registration_number'], ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <div>
            <h2>Vélo <?= htmlspecialchars($bike['registration_number'], ENT_QUOTES, 'UTF-8') ?></h2>
            <a href="index.php">← Retour aux vélos</a>
        </div>
    </section>

    <?php /* Dates déjà prises : aide le citoyen à choisir une période libre. */ ?>
    <?php if ($periodes): ?>
        <section class="alert alert-info">
            <strong>Déjà réservé</strong>
            <ul>
                <?php foreach ($periodes as $p): ?>
                    <li>
                        du <?= htmlspecialchars(date('d/m/Y', strtotime($p['start_date'])), ENT_QUOTES, 'UTF-8') ?>
                        au <?= htmlspecialchars(date('d/m/Y', strtotime($p['end_date'])), ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if ($erreurs): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($erreurs as $e): ?>
                    <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="panel form-grid" method="post" action="index.php?page=reserve">
        <!-- Champ caché : renvoie l'id du vélo au contrôleur avec le formulaire. -->
        <input type="hidden" name="bike_id" value="<?= (int) $bike['bike_id'] ?>">

        <div class="form-group">
            <label for="name">Nom et prénom</label>
            <input type="text" id="name" name="name" maxlength="255" required
                   value="<?= htmlspecialchars($valeurs['name'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="255" required
                   value="<?= htmlspecialchars($valeurs['email'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <!-- min = aujourd'hui : le navigateur bloque les dates passées (le contrôleur revérifie quand même). -->
        <div class="form-group">
            <label for="start_date">Du</label>
            <input type="date" id="start_date" name="start_date" required min="<?= date('Y-m-d') ?>"
                   value="<?= htmlspecialchars($valeurs['start_date'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="end_date">Au</label>
            <input type="date" id="end_date" name="end_date" required min="<?= date('Y-m-d') ?>"
                   value="<?= htmlspecialchars($valeurs['end_date'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group form-group-full">
            <button type="submit">Envoyer ma demande</button>
        </div>
    </form>

</main>
</body>
</html>
