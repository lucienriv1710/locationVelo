<?php
declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use PDO;

/**
 * MODÈLE Bike : toutes les requêtes SQL sur la table « bikes » (les vélos).
 */
class Bike
{
    private PDO $db;

    public function __construct()
    {
        // On récupère la connexion unique partagée (Singleton).
        $this->db = Database::getInstance()->getConnection();
    }

    /** Tous les vélos (disponibles ou non), pour le tableau de bord employés. */
    public function all(): array
    {
        // query() suffit ici : la requête ne contient aucune donnée venant de l'utilisateur.
        return $this->db
            ->query('SELECT bike_id, registration_number, availability, photo FROM bikes ORDER BY registration_number')
            ->fetchAll();
    }

    /** Uniquement les vélos disponibles (availability = 1), pour l'accueil public. */
    public function available(): array
    {
        return $this->db
            ->query('SELECT bike_id, registration_number, photo FROM bikes WHERE availability = 1 ORDER BY registration_number')
            ->fetchAll();
    }

    /**
     * Un vélo précis, seulement s'il est disponible.
     * Retourne null s'il n'existe pas ou s'il est indisponible : on ne peut pas le réserver.
     */
    public function findAvailable(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT bike_id, registration_number, photo FROM bikes WHERE bike_id = ? AND availability = 1'
        );
        $stmt->execute([$id]);
        $bike = $stmt->fetch();

        // fetch() renvoie false quand il n'y a aucun résultat : on le convertit en null.
        return $bike === false ? null : $bike;
    }

    /** Vrai si une immatriculation est déjà utilisée (pour éviter les doublons). */
    public function exists(string $registrationNumber): bool
    {
        // « SELECT 1 » : on ne veut pas les données, juste savoir si une ligne existe.
        $stmt = $this->db->prepare('SELECT 1 FROM bikes WHERE registration_number = ?');
        $stmt->execute([$registrationNumber]);

        return $stmt->fetchColumn() !== false;
    }

    /** Enregistre un nouveau vélo. $photo = nom du fichier image, ou null s'il n'y en a pas. */
    public function create(string $registrationNumber, bool $available, ?string $photo): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO bikes (registration_number, availability, photo) VALUES (?, ?, ?)'
        );
        // La colonne availability est un TINYINT : on stocke 1 (disponible) ou 0 (indisponible).
        $stmt->execute([$registrationNumber, $available ? 1 : 0, $photo]);
    }
}
