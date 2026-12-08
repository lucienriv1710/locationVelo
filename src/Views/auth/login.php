<?php
/* Vue : connexion employés ($erreur). */
?>
    <main class="container">
        <section class="panel auth-panel">
            <h1>Connexion employés</h1>
            <p class="muted">Connecte-toi pour accéder à l’administration.</p>

            <?php if ($erreur): ?>
                <div class="alert alert-error" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="post" action="index.php?url=login">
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
