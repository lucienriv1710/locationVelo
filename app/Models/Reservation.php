<?php
declare(strict_types=1);

namespace App\Models;

use App\Database\Database;
use PDO;

/**
 * MODÈLE Reservation : toutes les requêtes SQL sur la table « reservations ».
 *
 * Une réservation passe par trois statuts :
 *   pending  = en attente (créée par un citoyen)
 *   accepted = acceptée par un employé
 *   rejected = refusée par un employé
 * Il n'y a pas de table « clients » : le nom et l'e-mail du citoyen sont stockés dans la réservation.
 */
class Reservation
{
    private PDO $db;

    public function __construct()
    {
        // On récupère la connexion unique partagée (Singleton).
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Réservations en attente, des plus anciennes aux plus récentes,
     * avec l'immatriculation du vélo (récupérée grâce à la jointure avec « bikes »).
     */
    public function pending(): array
    {
        // <<<'SQL' … SQL; : syntaxe « nowdoc » pour écrire une longue requête sur plusieurs lignes.
        $sql = <<<'SQL'
            SELECT r.res_id, r.res_num, r.res_date, r.start_date, r.end_date,
                   r.citizen_name, r.citizen_email, b.registration_number
            FROM reservations AS r
            INNER JOIN bikes AS b ON b.bike_id = r.bike_id
            WHERE r.status = 'pending'
            ORDER BY r.res_date ASC
            SQL;

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Réservations déjà traitées (acceptées ou refusées), des plus récentes aux plus anciennes,
     * avec l'immatriculation du vélo et le prénom de l'employé qui les a traitées.
     * LEFT JOIN sur users : si le compte de l'employé a été supprimé (processed_by = NULL),
     * la réservation reste affichée.
     */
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

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Accepte ou refuse une réservation et retient quel employé l'a traitée.
     * « AND status = 'pending' » : une réservation déjà traitée ne peut pas être modifiée.
     */
    public function setStatus(int $id, string $status, int $processedBy): void
    {
        // Sécurité : on n'accepte que les deux statuts prévus.
        if (!in_array($status, ['accepted', 'rejected'], true)) {
            throw new \InvalidArgumentException('Statut de réservation invalide.');
        }

        $stmt = $this->db->prepare(
            "UPDATE reservations SET status = ?, processed_by = ? WHERE res_id = ? AND status = 'pending'"
        );
        $stmt->execute([$status, $processedBy, $id]);
    }

    /** Supprime définitivement une réservation. */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM reservations WHERE res_id = ?');
        $stmt->execute([$id]);
    }

    /**
     * Périodes déjà prises (en attente ou acceptées) pour un vélo, à partir d'aujourd'hui.
     * Affichées sur la page de réservation pour que le citoyen choisisse des dates libres.
     */
    public function bookedPeriods(int $bikeId): array
    {
        $sql = <<<'SQL'
            SELECT start_date, end_date
            FROM reservations
            WHERE bike_id = ?
              AND status IN ('pending', 'accepted')
              AND end_date >= CURDATE()
            ORDER BY start_date ASC
            SQL;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$bikeId]);

        return $stmt->fetchAll();
    }

    /**
     * Crée une demande de réservation si le vélo est libre sur la période.
     * Retourne le numéro de réservation, ou null si le vélo est déjà réservé.
     *
     * Tout se passe dans une TRANSACTION : soit tout réussit (commit),
     * soit rien n'est enregistré (rollBack).
     */
    public function createIfFree(int $bikeId, string $name, string $email, string $start, string $end): ?string
    {
        $this->db->beginTransaction();
        try {
            // Verrouille la ligne du vélo : deux demandes simultanées ne peuvent pas passer toutes les deux.
            // La seconde attend que la première soit terminée avant de faire sa propre vérification.
            $lock = $this->db->prepare('SELECT bike_id FROM bikes WHERE bike_id = ? FOR UPDATE');
            $lock->execute([$bikeId]);

            // Deux périodes se chevauchent si l'une commence avant la fin de l'autre et inversement.
            // Exemple : déjà réservé du 5 au 7 → une demande du 6 au 9 est refusée, du 8 au 9 acceptée.
            // Les réservations refusées (rejected) ne bloquent pas les dates.
            $check = $this->db->prepare(
                "SELECT 1 FROM reservations
                 WHERE bike_id = ? AND status IN ('pending', 'accepted')
                   AND start_date <= ? AND end_date >= ?
                 LIMIT 1"
            );
            $check->execute([$bikeId, $end, $start]);
            if ($check->fetchColumn() !== false) {
                // Vélo déjà pris : on annule la transaction et on prévient le contrôleur avec null.
                $this->db->rollBack();
                return null;
            }

            // Le statut n'est pas précisé : MySQL met « pending » par défaut (voir script.sql).
            $insert = $this->db->prepare(
                'INSERT INTO reservations (res_num, bike_id, citizen_name, citizen_email, start_date, end_date)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            for ($tentative = 0; ; $tentative++) {
                // Numéro lisible et unique : RES- + date du jour + 6 caractères aléatoires.
                // Exemple : RES-20261203-B17B59 (19 caractères, la colonne en accepte 20).
                $resNum = 'RES-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
                try {
                    $insert->execute([$resNum, $bikeId, $name, $email, $start, $end]);
                    break; // Insertion réussie : on sort de la boucle.
                } catch (\PDOException $e) {
                    // 23000 = numéro déjà utilisé (clé unique) : on en tire un autre.
                    // Au bout de 5 essais (très improbable), on abandonne.
                    if ($e->getCode() !== '23000' || $tentative >= 4) {
                        throw $e;
                    }
                }
            }

            // Tout s'est bien passé : on valide définitivement l'enregistrement.
            $this->db->commit();
            return $resNum;
        } catch (\Throwable $e) {
            // Erreur imprévue : on annule tout ce qui a été fait dans la transaction, puis on relance l'erreur.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Une réservation retrouvée par son numéro (avec l'immatriculation du vélo).
     * Retourne null si le numéro n'existe pas.
     */
    public function findByNumber(string $resNum): ?array
    {
        $sql = <<<'SQL'
            SELECT r.res_num, r.citizen_name, r.citizen_email, r.start_date, r.end_date,
                   r.status, b.registration_number
            FROM reservations AS r
            INNER JOIN bikes AS b ON b.bike_id = r.bike_id
            WHERE r.res_num = ?
            SQL;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$resNum]);
        $reservation = $stmt->fetch();

        return $reservation === false ? null : $reservation;
    }
}
