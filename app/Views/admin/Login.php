<?php
/*
 * VUE : formulaire de connexion des employés.
 * Variable reçue du contrôleur (AuthController::login) : $erreur (message, vide s'il n'y en a pas).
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
    <title>Connexion - Location de vélos</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
    <?php require __DIR__ . '/../layouts/public_menu.php'; ?>
    <main class="container">
        <section class="panel auth-panel">
            <h1>Connexion employés</h1>
            <p class="muted">Connecte-toi pour accéder à l’administration.</p>

            <?php if ($erreur): ?>
                <div class="alert alert-error" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" action="index.php?page=login">
                <div class="form-group">
                    <label for="login">Identifiant</label>
                    <input id="login" type="text" name="login" required>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input id="password" type="password" name="password" required>
                </div>
                <button type="submit">Se connecter</button>
            </form>
        </section>
    </main>
</body>
</html>