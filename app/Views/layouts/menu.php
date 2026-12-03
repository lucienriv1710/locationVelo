<?php
/*
 * MORCEAU DE VUE : menu du tableau de bord employés.
 * Inclus en haut de chaque page admin avec require (évite de répéter le même code partout).
 */
?>
<header class="header">
    <div class="container">
        <a class="brand" href="index.php?page=reservations">Location de vélos</a>
        <nav class="nav" aria-label="Navigation principale">
            <a href="index.php?page=reservations">Réservations</a>
            <a href="index.php?page=bikes">Vélos</a>
            <a href="index.php?page=users">Comptes</a>
            <span class="nav-user">Connecté : <?= htmlspecialchars((string) ($_SESSION['user']['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
            <!-- Déconnexion en POST (formulaire) et pas avec un simple lien : voir AuthController::logout(). -->
            <form method="post" action="index.php?page=logout">
                <button type="submit">Se déconnecter</button>
            </form>
        </nav>
    </div>
</header>
