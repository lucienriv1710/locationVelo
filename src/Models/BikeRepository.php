<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class BikeRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnexion();
    }

    private function toEntities(array $rows): array
    {
        return array_map(static fn (array $row) => hydrate(new Bike(), $row), $rows);
    }

    public function findAll(): array
    {
        $rows = $this->db->query('SELECT bike_id, registration_number, availability, photo FROM bikes ORDER BY registration_number')->fetchAll();

        return $this->toEntities($rows);
    }

    public function findAllAvailable(): array
    {
        $rows = $this->db->query('SELECT bike_id, registration_number, availability, photo FROM bikes WHERE availability = 1 ORDER BY registration_number')->fetchAll();

        return $this->toEntities($rows);
    }

    public function findAvailable(int $id): ?Bike
    {
        $stmt = $this->db->prepare(
            'SELECT bike_id, registration_number, availability, photo FROM bikes WHERE bike_id = :bike_id AND availability = 1'
        );
        $stmt->bindValue(':bike_id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return hydrate(new Bike(), $row);
    }

    public function exists(string $registrationNumber): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM bikes WHERE registration_number = :registration_number');
        $stmt->bindValue(':registration_number', $registrationNumber, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    public function insert(string $registrationNumber, bool $available, ?string $photo): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO bikes (registration_number, availability, photo) VALUES (:registration_number, :availability, :photo)'
        );
        if ($available) {
            $disponibilite = 1;
        } else {
            $disponibilite = 0;
        }

        $stmt->bindValue(':registration_number', $registrationNumber, PDO::PARAM_STR);
        $stmt->bindValue(':availability', $disponibilite, PDO::PARAM_INT);
        $stmt->bindValue(':photo', $photo, PDO::PARAM_STR);
        $stmt->execute();
    }
}
    