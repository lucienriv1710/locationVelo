<?php
/* Vue : comptes employés ($erreur, $users). */
?>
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
                                <td><?= htmlspecialchars($u->getFullName(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($u->getLogin(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($u->getRole(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php /* Supprimer : admin seulement, pas son propre compte. */ ?>
                                    <?php if (\App\Helper\Auth::isAdmin() && $u->getUserId() !== (int) $_SESSION['user']['id']): ?>
                                        <form method="post" action="index.php?url=user_delete">
                                            <input type="hidden" name="user_id" value="<?= $u->getUserId() ?>">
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
        <form class="form-grid" method="post" action="index.php?url=users">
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
                <?php /* Seul un admin choisit le rôle. */ ?>
                <?php if (\App\Helper\Auth::isAdmin()): ?>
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
