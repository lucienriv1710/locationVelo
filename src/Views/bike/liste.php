<?php
/* Vue : gestion des vélos ($erreur, $bikes). */
?>
<main class="container">
    <div class="page-intro">
        <h1>Vélos</h1>
        <p>Ajoute et consulte les vélos de la flotte.</p>
    </div>

    <?php if ($erreur !== ''): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <section class="panel">
        <h2>Enregistrer un vélo</h2>
        <!-- enctype obligatoire pour envoyer la photo. -->
        <form class="form-grid" method="post" action="index.php?url=bikes" enctype="multipart/form-data">
            <div class="form-group">
                <label for="registration_number">Numéro d'immatriculation</label>
                <input id="registration_number" name="registration_number" required>
            </div>
            <div class="form-group">
                <label for="photo">Photo (JPG, PNG ou WEBP, 5 Mo maximum)</label>
                <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="form-group form-group-full">
                <label><input type="checkbox" name="availability" checked> Disponible</label>
            </div>
            <div class="form-group form-group-full">
                <button type="submit">Enregistrer le vélo</button>
            </div>
        </form>
    </section>

    <section>
        <h2>Liste des vélos</h2>
        <div class="table-wrapper">
            <table>
                <caption>Vélos enregistrés</caption>
                <thead>
                    <tr><th>Photo</th><th>Immatriculation</th><th>Disponibilité</th></tr>
                </thead>
                <tbody>
                    <?php if ($bikes === []): ?>
                        <tr><td colspan="3">Aucun vélo enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bikes as $b): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($b->getPhoto())): ?>
                                        <?php /* rawurlencode : nom de fichier sûr dans l'URL. */ ?>
                                        <img class="table-image" src="assets/img/bikes/<?= rawurlencode($b->getPhoto()) ?>" alt="Vélo <?= htmlspecialchars($b->getRegistrationNumber(), ENT_QUOTES, 'UTF-8') ?>">
                                    <?php else: ?>
                                        Aucune photo
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($b->getRegistrationNumber()) ?></td>
                                <td><?php if ($b->isAvailable()): ?>Disponible<?php else: ?>Indisponible<?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
