<?php
/* Layout : en-tête HTML, menu, puis le contenu de la vue ($content). */
use App\Helper\Auth;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? '', ENT_QUOTES, 'UTF-8') ?> - Location de vélos</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php if (Auth::isAuthenticated()): ?>
    <!-- Menu employés -->
    <header class="header">
        <div class="container">
            <a class="brand" href="index.php?url=reservations">Location de vélos</a>
            <nav class="nav" aria-label="Navigation principale">
                <a href="index.php?url=reservations">Réservations</a>
                <a href="index.php?url=bikes">Vélos</a>
                <a href="index.php?url=users">Comptes</a>
                <span class="nav-user">Connecté : <?= htmlspecialchars((string) ($_SESSION['user']['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                <!-- Déconnexion en POST. -->
                <form method="post" action="index.php?url=logout">
                    <button type="submit">Se déconnecter</button>
                </form>
            </nav>
        </div>
    </header>
<?php else: ?>
    <!-- Menu public -->
    <header class="header">
        <div class="container">
            <a class="brand" href="index.php">Location de vélos</a>
            <nav class="nav" aria-label="Navigation principale">
                <a href="index.php">Vélos disponibles</a>
                <a href="index.php?url=login">Espace employés</a>
            </nav>
        </div>
    </header>
<?php endif; ?>

<?= $content ?? '' ?>
</body>
</html>
