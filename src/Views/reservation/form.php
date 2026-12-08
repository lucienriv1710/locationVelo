<?php
/* Vue publique : réservation ($bike, $periodes, $erreurs, $valeurs). */
?>
<main class="container">
    <div class="page-intro">
        <h1>Réserver un vélo</h1>
        <p>Complète le formulaire pour envoyer ta demande.</p>
    </div>

    <section class="panel bike-summary">
        <?php if (!empty($bike->getPhoto())): ?>
            <img src="assets/img/bikes/<?= rawurlencode($bike->getPhoto()) ?>"
                 alt="Vélo <?= htmlspecialchars($bike->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <div>
            <h2>Vélo <?= htmlspecialchars($bike->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?></h2>
            <a href="index.php">← Retour aux vélos</a>
        </div>
    </section>

    <?php /* Dates déjà prises. */ ?>
    <?php if ($periodes): ?>
        <section class="alert alert-info">
            <strong>Déjà réservé</strong>
            <ul>
                <?php foreach ($periodes as $p): ?>
                    <li>
                        du <?= htmlspecialchars(date('d/m/Y', strtotime($p->getStartDate())), ENT_QUOTES, 'UTF-8') ?>
                        au <?= htmlspecialchars(date('d/m/Y', strtotime($p->getEndDate())), ENT_QUOTES, 'UTF-8') ?>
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

    <form class="panel form-grid" method="post" action="index.php?url=reserve">
        <!-- Id du vélo (caché). -->
        <input type="hidden" name="bike_id" value="<?= $bike->getBikeId() ?>">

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

        <!-- Pas de date passée (revérifié côté serveur). -->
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
