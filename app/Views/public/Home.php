<?php
/*
 * VUE PUBLIQUE : accueil, liste des vélos disponibles.
 * Variable reçue du contrôleur (PublicController::home) : $bikes.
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
    <title>Vélos disponibles - Location de vélos</title>
</head>
<body>
<?php require __DIR__ . '/../layouts/public_menu.php'; ?>
<h1>Louer un vélo</h1>
<p>Choisis un vélo, puis indique tes dates. Un employé validera ta demande.</p>

<?php if (!$bikes): ?>
    <p>Aucun vélo n’est disponible pour le moment.</p>
<?php else: ?>
    <ul>
        <?php foreach ($bikes as $b): ?>
            <li>
                <?php if (!empty($b['photo'])): ?>
                    <img src="public/assets/img/bikes/<?= rawurlencode($b['photo']) ?>"
                         alt="Vélo <?= htmlspecialchars($b['registration_number'], ENT_QUOTES, 'UTF-8') ?>"
                         width="200">
                <?php endif; ?>
                <p>Vélo <?= htmlspecialchars($b['registration_number'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php /* (int) garantit qu'on met bien un nombre dans l'URL. */ ?>
                <a href="index.php?page=reserve&amp;bike_id=<?= (int) $b['bike_id'] ?>">Réserver ce vélo</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</body>
</html>
