<?php
/*
 * VUE : gestion des comptes employés (liste + formulaire de création).
 * Variables reçues du contrôleur (UserController::index) : $erreur, $users (tableau de comptes).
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
    <title>Gestion des comptes - Location de vélos</title>
    <link rel="stylesheet" href="public/assets/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../layouts/menu.php'; ?>
<main class="container">
    <div class="page-intro">
        <h1>Gestion des comptes</h1>
        <p>Gère les accès à l’espace employés.</p>
    </div>

    <?php if ($erreur !== ''): ?>
        <div class="alert alert-error" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <section class="panel">
        <h2>Comptes enregistrés</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Nom</th><th>Identifiant</th><th>Rôle</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if ($users === []): ?>
                        <tr><td colspan="4">Aucun compte enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['firstname'] . ' ' . $u['lastname'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($u['login'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php /* Bouton Supprimer : visible seulement pour un admin, et jamais sur son propre compte. */ ?>
                                    <?php if (\App\Core\Auth::isAdmin() && (int) $u['user_id'] !== (int) $_SESSION['user']['id']): ?>
                                        <form method="post" action="index.php?page=user_delete">
                                            <input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>">
                                            <button class="btn-danger" type="submit">Supprimer</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <h2>Créer un compte</h2>
        <form class="form-grid" method="post" action="index.php?page=users">
            <div class="form-group">
                <label for="firstname">Prénom</label>
                <input id="firstname" name="firstname" required>
            </div>
            <div class="form-group">
                <label for="lastname">Nom</label>
                <input id="lastname" name="lastname" required>
            </div>
            <div class="form-group">
                <label for="login">Identifiant</label>
                <input id="login" name="login" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group form-group-full">
                <label for="role">Rôle</label>
                <?php /* Seul un admin peut choisir le rôle ; un employé crée forcément un employé (revérifié dans le contrôleur). */ ?>
                <?php if (\App\Core\Auth::isAdmin()): ?>
                    <select id="role" name="role">
                        <option value="employee">Employé</option>
                        <option value="admin">Administrateur</option>
                    </select>
                <?php else: ?>
                    <input id="role" type="text" value="Employé" disabled>
                    <input type="hidden" name="role" value="employee">
                <?php endif; ?>
            </div>
            <div class="form-group form-group-full">
                <button type="submit">Créer le compte</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>