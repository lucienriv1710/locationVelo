<?php
/*
 * VUE : réservations en attente (boutons Valider / Refuser / Supprimer) + historique des réservations traitées.
 * Variables reçues du contrôleur (ReservationController::index) : $reservations (en attente), $traitees (acceptées/refusées).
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

    <?php /* Historique : réservations déjà acceptées ou refusées (lecture seule, sauf suppression admin). */ ?>
    <h2 class="section-title">Réservations traitées</h2>
    <?php
    // Statut stocké en base → texte affiché et classe CSS du badge.
    $statuts = [
        'accepted' => ['Acceptée', 'badge-accepted'],
        'rejected' => ['Refusée', 'badge-rejected'],
    ];
    ?>
    <?php if (!$traitees): ?>
        <p class="empty-state">Aucune réservation traitée pour le moment.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table>
                <caption>Historique</caption>
                <thead>
                    <tr>
                        <th>N°</th><th>Vélo</th><th>Demandeur</th>
                        <th>Du</th><th>Au</th><th>Statut</th><th>Traitée par</th>
                        <?php if (\App\Core\Auth::isAdmin()): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($traitees as $r): ?>
                        <?php [$libelle, $classe] = $statuts[$r['status']] ?? [$r['status'], '']; ?>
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
                            <td><span class="badge <?= $classe ?>"><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <?php /* « ?? » : si le compte de l'employé a été supprimé, on affiche un tiret. */ ?>
                            <td><?= htmlspecialchars($r['processed_by_name'] ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                            <?php if (\App\Core\Auth::isAdmin()): ?>
                                <td>
                                    <form class="inline-form" method="post" action="index.php?page=reservation_delete">
                                        <input type="hidden" name="res_id" value="<?= (int) $r['res_id'] ?>">
                                        <button class="btn-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>