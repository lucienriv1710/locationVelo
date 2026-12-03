<?php
/*
 * VUE : réservations en attente, avec les boutons Valider / Refuser / Supprimer.
 * Variable reçue du contrôleur (ReservationController::index) : $reservations.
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
    <title>Réservations - Location de vélos</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../layouts/menu.php'; ?>
<main class="container">
    <div class="page-intro">
        <h1>Réservations en attente</h1>
        <p>Consulte et traite les demandes de réservation.</p>
    </div>

<?php
// Petite fonction pour afficher une date MySQL (2026-12-05 00:00:00) au format français (05/12/2026 00:00).
$formaterDate = static function (?string $date): string {
    if ($date === null || trim($date) === '') {
        return 'Date indisponible';
    }

    $horodatage = strtotime($date);
    return $horodatage === false ? 'Date indisponible' : date('d/m/Y H:i', $horodatage);
};
?>

    <?php if (!$reservations): ?>
        <p class="empty-state">Aucune réservation en attente.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <caption>Demandes à traiter</caption>
                <thead>
                    <tr>
                        <th>N°</th><th>Vélo</th><th>Demandeur</th>
                        <th>Du</th><th>Au</th><th>Demandée le</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['res_num'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($r['registration_number'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= htmlspecialchars($r['citizen_name'], ENT_QUOTES, 'UTF-8') ?><br>
                                <a href="mailto:<?= htmlspecialchars($r['citizen_email'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($r['citizen_email'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($formaterDate($r['start_date'] ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($formaterDate($r['end_date'] ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($formaterDate($r['res_date'] ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="actions">
                                    <!-- Un seul formulaire, deux boutons : la valeur de « decision » dit lequel a été cliqué. -->
                                    <form class="inline-form" method="post" action="index.php?page=reservation_process">
                                        <input type="hidden" name="res_id" value="<?= (int) $r['res_id'] ?>">
                                        <button type="submit" name="decision" value="accept">Valider</button>
                                        <button class="btn-warning" type="submit" name="decision" value="reject">Refuser</button>
                                    </form>
                                    <?php /* Suppression réservée aux administrateurs. */ ?>
                                    <?php if (\App\Core\Auth::isAdmin()): ?>
                                        <form class="inline-form" method="post" action="index.php?page=reservation_delete">
                                            <input type="hidden" name="res_id" value="<?= (int) $r['res_id'] ?>">
                                            <button class="btn-danger" type="submit">Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>