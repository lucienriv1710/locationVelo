<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

/** Modèle Reservation. Statuts : pending, accepted, rejected. */
class ReservationRepository
{
    private PDO $db;

    public function __construct()
    {
        // Connexion partagée (Singleton).
        $this->db = Database::getInstance()->getConnexion();
    }

    /** Lignes SQL → objets Reservation. */
    private function toEntities(array $rows): array
    {
        return array_map(static fn (array $row) => hydrate(new Reservation(), $row), $rows);
    }

    /** Réservations en attente, plus anciennes d'abord. */
    public function pending(): array
    {
        // Nowdoc : requête sur plusieurs lignes.
        $sql = <<<'SQL'
            SELECT r.res_id, r.res_num, r.res_date, r.start_date, r.end_date,
                   r.citizen_name, r.citizen_email, b.registration_number
            FROM reservations AS r
            INNER JOIN bikes AS b ON b.bike_id = r.bike_id
            WHERE r.status = 'pending'
            ORDER BY r.res_date ASC
            SQL;

        return $this->toEntities($this->db->query($sql)->fetchAll());
    }

    /** Réservations traitées (LEFT JOIN : garde celles d'un employé supprimé). */
    public function processed(): array
    {
        $sql = <<<'SQL'
            SELECT r.res_id, r.res_num, r.start_date, r.end_date, r.status,
                    r.citizen_name, r.citizen_email, b.registration_number,
                    u.firstname AS processed_by_name
                FROM reservations AS r
            INNER JOIN bikes AS b ON b.bike_id = r.bike_id
            LEFT JOIN users AS u ON u.user_id = r.processed_by
            WHERE r.status IN ('accepted', 'rejected')
            ORDER BY r.start_date DESC
            SQL;

        return $this->toEntities($this->db->query($sql)->fetchAll());
    }

    /** Accepte ou refuse (seulement si encore en attente). */
    public function setStatus(int $id, string $status, int $processedBy): void
    {
        // Seulement les deux statuts prévus.
        if (!in_array($status, ['accepted', 'rejected'], true)) {
            throw new \InvalidArgumentException('Statut de réservation invalide.');
        }

        $stmt = $this->db->prepare(
            "UPDATE reservations SET status = :status, processed_by = :processed_by WHERE res_id = :res_id AND status = 'pending'"
        );
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':processed_by', $processedBy, PDO::PARAM_INT);
        $stmt->bindValue(':res_id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /** Supprime une réservation. */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM reservations WHERE res_id = :res_id');
        $stmt->bindValue(':res_id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /** Périodes déjà prises pour un vélo (à venir). */
    public function bookedPeriods(int $bikeId): array
    {
        $sql = <<<'SQL'
            SELECT start_date, end_date
            FROM reservations
            WHERE bike_id = :bike_id
              AND status IN ('pending', 'accepted')
              AND end_date >= CURDATE()
            ORDER BY start_date ASC
            SQL;
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
        $stmt->execute();

        return $this->toEntities($stmt->fetchAll());
    }

    /** Crée la réservation si le vélo est libre (transaction). Retourne le numéro ou null. */
    public function createIfFree(int $bikeId, string $name, string $email, string $start, string $end): ?string
    {
        $this->db->beginTransaction();
        try {
            // Verrou : deux demandes simultanées ne passent pas toutes les deux.
            $lock = $this->db->prepare('SELECT bike_id FROM bikes WHERE bike_id = :bike_id FOR UPDATE');
            $lock->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
            $lock->execute();

            // Chevauchement avec une réservation en attente ou acceptée ?
            $check = $this->db->prepare(
                "SELECT 1 FROM reservations
                 WHERE bike_id = :bike_id AND status IN ('pending', 'accepted')
                   AND start_date <= :end_date AND end_date >= :start_date
                 LIMIT 1"
            );
            $check->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
            $check->bindValue(':end_date', $end, PDO::PARAM_STR);
            $check->bindValue(':start_date', $start, PDO::PARAM_STR);
            $check->execute();
            if ($check->fetchColumn() !== false) {
                // Déjà pris : on annule.
                $this->db->rollBack();
                return null;
            }

            // Statut « pending » par défaut.
            $insert = $this->db->prepare(
                'INSERT INTO reservations (res_num, bike_id, citizen_name, citizen_email, start_date, end_date)
                 VALUES (:res_num, :bike_id, :citizen_name, :citizen_email, :start_date, :end_date)'
            );
            $insert->bindValue(':bike_id', $bikeId, PDO::PARAM_INT);
            $insert->bindValue(':citizen_name', $name, PDO::PARAM_STR);
            $insert->bindValue(':citizen_email', $email, PDO::PARAM_STR);
            $insert->bindValue(':start_date', $start, PDO::PARAM_STR);
            $insert->bindValue(':end_date', $end, PDO::PARAM_STR);
            for ($tentative = 0; ; $tentative++) {
                // Numéro : RES-AAAAMMJJ-XXXXXX.
                $resNum = 'RES-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                try {
                    // Le numéro change à chaque essai.
                    $insert->bindValue(':res_num', $resNum, PDO::PARAM_STR);
                    $insert->execute();
                    break; // Insertion réussie.
                } catch (\PDOException $e) {
                    // Numéro déjà pris (23000) : on réessaie, 5 fois max.
                    if ($e->getCode() !== '23000' || $tentative >= 4) {
                        throw $e;
                    }
                }
            }

            // Tout est bon : on valide.
            $this->db->commit();
            return $resNum;
        } catch (\Throwable $e) {
            // Erreur : on annule tout.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Réservation par numéro, ou null. */
    public function findByNumber(string $resNum): ?Reservation
    {
        $sql = <<<'SQL'
            SELECT r.res_num, r.citizen_name, r.citizen_email, r.start_date, r.end_date,
                   r.status, b.registration_number
            FROM reservations AS r
            INNER JOIN bikes AS b ON b.bike_id = r.bike_id
            WHERE r.res_num = :res_num
            SQL;
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':res_num', $resNum, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return hydrate(new Reservation(), $row);
    }
}
