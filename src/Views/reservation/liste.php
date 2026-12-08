<?php
/* Vue : réservations en attente + historique ($reservations, $traitees). */
?>
<main class="container">
    <div class="page-intro">
        <h1>Réservations en attente</h1>
        <p>Consulte et traite les demandes de réservation.</p>
    </div>

<?php
// Date MySQL → format français.
$formaterDate = static function (?string $date): string {
    if ($date === null || trim($date) === '') {
        return 'Date indisponible';
    }

    $horodatage = strtotime($date);
    if ($horodatage === false) {
        return 'Date indisponible';
    }

    return date('d/m/Y H:i', $horodatage);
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
                            <td><?= htmlspecialchars($r->getResNum(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($r->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= htmlspecialchars($r->getCitizenName(), ENT_QUOTES, 'UTF-8') ?><br>
                                <a href="mailto:<?= htmlspecialchars($r->getCitizenEmail(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($r->getCitizenEmail(), ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($formaterDate($r->getStartDate() ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($formaterDate($r->getEndDate() ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($formaterDate($r->getResDate() ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="actions">
                                    <!-- Deux boutons : « decision » dit lequel. -->
                                    <form class="inline-form" method="post" action="index.php?url=reservation_process">
                                        <input type="hidden" name="res_id" value="<?= $r->getResId() ?>">
                                        <button type="submit" name="decision" value="accept">Valider</button>
                                        <button class="btn-warning" type="submit" name="decision" value="reject">Refuser</button>
                                    </form>
                                    <?php /* Suppression : admin seulement. */ ?>
                                    <?php if (\App\Helper\Auth::isAdmin()): ?>
                                        <form class="inline-form" method="post" action="index.php?url=reservation_delete">
                                            <input type="hidden" name="res_id" value="<?= $r->getResId() ?>">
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

    <?php /* Historique des réservations traitées. */ ?>
    <h2 class="section-title">Réservations traitées</h2>
    <?php
    // Statut → texte et classe du badge.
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
                        <?php if (\App\Helper\Auth::isAdmin()): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($traitees as $r): ?>
                        <?php [$libelle, $classe] = $statuts[$r->getStatus()] ?? [$r->getStatus(), '']; ?>
                        <tr>
                            <td><?= htmlspecialchars($r->getResNum(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($r->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= htmlspecialchars($r->getCitizenName(), ENT_QUOTES, 'UTF-8') ?><br>
                                <a href="mailto:<?= htmlspecialchars($r->getCitizenEmail(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($r->getCitizenEmail(), ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($formaterDate($r->getStartDate() ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($formaterDate($r->getEndDate() ?? null), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge <?= $classe ?>"><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <?php /* Tiret si l'employé a été supprimé. */ ?>
                            <td><?= htmlspecialchars($r->getProcessedByName() ?? '—', ENT_QUOTES, 'UTF-8') ?></td>
                            <?php if (\App\Helper\Auth::isAdmin()): ?>
                                <td>
                                    <form class="inline-form" method="post" action="index.php?url=reservation_delete">
                                        <input type="hidden" name="res_id" value="<?= $r->getResId() ?>">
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
