<?php
declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use PDO;

/**
 * MODÈLE User : toutes les requêtes SQL sur la table « users » (les comptes des employés).
 *
 * Rôle d'un modèle dans le MVC : parler à la base de données.
 * Il ne gère ni l'affichage (c'est la vue) ni les formulaires (c'est le contrôleur).
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        // On récupère la connexion unique partagée (Singleton).
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Cherche un employé par son identifiant de connexion.
     * Retourne la ligne (tableau) ou false si aucun compte ne correspond.
     */
    public function findByLogin(string $login): array|false
    {
        // Requête préparée : le « ? » est remplacé par $login de façon sûre (pas d'injection SQL).
        $stmt = $this->db->prepare('SELECT user_id, firstname, lastname, login, password, role FROM users WHERE login = ?');
        $stmt->execute([$login]);
        return $stmt->fetch();
    }

    /** Liste de tous les comptes, triés par nom puis prénom (sans le mot de passe). */
    public function all(): array
    {
        return $this->db
            ->query('SELECT user_id, firstname, lastname, login, role FROM users ORDER BY lastname, firstname')
            ->fetchAll();
    }

    /** Crée un compte. Le mot de passe n'est jamais stocké en clair, seulement son hash. */
    public function create(string $firstname, string $lastname, string $login, string $password, string $role): void
    {
        // password_hash transforme le mot de passe en empreinte irréversible.
        // À la connexion, on le compare avec password_verify().
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (firstname, lastname, login, password, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$firstname, $lastname, $login, $hash, $role]);
    }

    /** Supprime un compte par son id. */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE user_id = ?');
        $stmt->execute([$id]);
    }
}
