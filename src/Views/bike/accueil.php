<?php
/* Vue publique : accueil ($bikes). */
?>
<main class="container">
    <?php /* Bandeau d'accueil. */ ?>
    <section class="hero">
        <div>
            <h1>Louer un vélo</h1>
            <p>Choisis un vélo, puis indique tes dates. Un employé validera ta demande.</p>
        </div>
        <span class="hero-count">
            <?php if (count($bikes) > 1): ?>
                <?= count($bikes) ?> vélos disponibles
            <?php else: ?>
                <?= count($bikes) ?> vélo disponible
            <?php endif; ?>
        </span>
    </section>

    <?php if (!$bikes): ?>
        <p class="empty-state">Aucun vélo n’est disponible pour le moment.</p>
    <?php else: ?>
        <?php /* Grille : 1, 2 ou 3 colonnes. */ ?>
        <ul class="bike-grid">
            <?php foreach ($bikes as $b): ?>
                <li class="card bike-card">
                    <div class="bike-card-media">
                        <?php if (!empty($b->getPhoto())): ?>
                            <img src="assets/img/bikes/<?= rawurlencode($b->getPhoto()) ?>"
                                 alt="Vélo <?= htmlspecialchars($b->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?>"
                                 loading="lazy">
                        <?php else: ?>
                            <?php /* Pas de photo : cadre gris. */ ?>
                            <div class="bike-card-placeholder">Pas de photo</div>
                        <?php endif; ?>
                        <span class="badge-available">Disponible</span>
                    </div>
                    <div class="card-body">
                        <h2>Vélo <?= htmlspecialchars($b->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="muted">Réservation à la journée</p>
                        <?php /* Id entier dans l'URL. */ ?>
                        <a class="btn" href="index.php?url=reserve&amp;bike_id=<?= $b->getBikeId() ?>">Réserver ce vélo</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
