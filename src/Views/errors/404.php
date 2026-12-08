<?php
/* Vue : page introuvable ($message). */
?>
<main class="container">
    <section class="panel">
        <h1>Page non trouvée</h1>
        <p><?= htmlspecialchars($message ?? 'Cette page n’existe pas.', ENT_QUOTES, 'UTF-8') ?></p>
        <a class="btn" href="index.php">Retour à l’accueil</a>
    </section>
</main>
