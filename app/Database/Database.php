<?php
// Mode strict : PHP refuse les types incorrects au lieu de les convertir en silence.
declare(strict_types=1);

namespace App\Database;

use PDO;

/**
 * Connexion à la base de données avec le patron de conception SINGLETON.
 *
 * Singleton = la classe ne peut exister qu'en UN SEUL exemplaire.
 * Ainsi toute l'application partage la même connexion PDO au lieu
 * d'en ouvrir une nouvelle à chaque requête (plus rapide, moins de ressources).
 *
 * Utilisation : Database::getInstance()->getConnection()
 */
class Database
{
    // L'unique instance de la classe (null tant qu'elle n'a pas été créée).
    private static ?Database $instance = null;

    // L'objet PDO qui sert à envoyer les requêtes SQL.
    private PDO $pdo;

    // private : impossible de faire "new Database()" depuis l'extérieur
    private function __construct()
    {
        // Lecture des identifiants MySQL dans config/config.php (fichier non envoyé sur git).
        $config = require dirname(__DIR__, 2) . '/config/config.php';
        $db = $config['db'];

        $this->pdo = new PDO(
            // DSN : décrit à quelle base se connecter (serveur, port, nom de la base, encodage).
            "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}",
            $db['user'],
            $db['password'],
            [
                // En cas d'erreur SQL, PDO lance une exception (au lieu d'échouer sans rien dire).
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Les résultats arrivent sous forme de tableaux associatifs : $ligne['nom_colonne'].
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Vraies requêtes préparées côté MySQL : protège contre les injections SQL.
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    // private : empêche de dupliquer l'instance avec "clone".
    private function __clone()
    {
    }

    /**
     * Retourne l'unique instance. Elle est créée au premier appel, puis réutilisée.
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Retourne l'objet PDO, utilisé par les modèles pour exécuter leurs requêtes.
     */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
