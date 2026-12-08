<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/** Modèle User : requêtes SQL sur la table users. */
class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        // Connexion partagée (Singleton).
        $this->db = Database::getInstance()->getConnexion();
    }

    /** Employé par login, ou null. */
    public function findByLogin(string $login): ?User
    {
        // :login est remplacé de façon sûre (anti-injection SQL).
        $stmt = $this->db->prepare('SELECT user_id, firstname, lastname, login, password, role FROM users WHERE login = :login');
        $stmt->bindValue(':login', $login, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return hydrate(new User(), $row);
    }

    /** Tous les comptes, triés par nom. */
    public function findAll(): array
    {
        $rows = $this->db->query('SELECT user_id, firstname, lastname, login, role FROM users ORDER BY lastname, firstname')->fetchAll();

        return array_map(static fn (array $row) => hydrate(new User(), $row), $rows);
    }

    /** Crée un compte (mot de passe hashé). */
    public function insert(string $firstname, string $lastname, string $login, string $password, string $role): void
    {
        // Hash irréversible, vérifié avec password_verify().
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (firstname, lastname, login, password, role) VALUES (:firstname, :lastname, :login, :password, :role)');
        $stmt->bindValue(':firstname', $firstname, PDO::PARAM_STR);
        $stmt->bindValue(':lastname', $lastname, PDO::PARAM_STR);
        $stmt->bindValue(':login', $login, PDO::PARAM_STR);
        $stmt->bindValue(':password', $hash, PDO::PARAM_STR);
        $stmt->bindValue(':role', $role, PDO::PARAM_STR);
        $stmt->execute();
    }

    /** Supprime un compte. */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE user_id = :user_id');
        $stmt->bindValue(':user_id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
