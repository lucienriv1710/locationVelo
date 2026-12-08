<?php
/* Vue publique : confirmation ($reservation). */
?>
<main class="container">
    <section class="panel">
        <div class="page-intro">
            <h1>Demande envoyée</h1>
            <p>Ta demande de réservation a bien été enregistrée.</p>
        </div>

        <p>
            Ton numéro de réservation :
            <strong class="reservation-number"><?= htmlspecialchars($reservation->getResNum(), ENT_QUOTES, 'UTF-8') ?></strong>
        </p>
        <p class="muted">Garde-le précieusement : il identifie ta demande auprès des employés.</p>

        <?php /* Statut en français. */ ?>
        <?php $statuts = ['pending' => 'En attente de validation', 'accepted' => 'Acceptée', 'rejected' => 'Refusée']; ?>
        <dl class="details-list">
            <dt>Vélo</dt>
            <dd><?= htmlspecialchars($reservation->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Du</dt>
            <dd><?= htmlspecialchars(date('d/m/Y', strtotime($reservation->getStartDate())), ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Au</dt>
            <dd><?= htmlspecialchars(date('d/m/Y', strtotime($reservation->getEndDate())), ENT_QUOTES, 'UTF-8') ?></dd>
            <dt>Au nom de</dt>
            <dd><?= htmlspecialchars($reservation->getCitizenName(), ENT_QUOTES, 'UTF-8') ?>
                (<?= htmlspecialchars($reservation->getCitizenEmail(), ENT_QUOTES, 'UTF-8') ?>)</dd>
            <dt>Statut</dt>
            <dd><?= htmlspecialchars($statuts[$reservation->getStatus()] ?? $reservation->getStatus(), ENT_QUOTES, 'UTF-8') ?></dd>
        </dl>

        <a class="btn" href="index.php">Retour aux vélos</a>
    </section>
</main>
