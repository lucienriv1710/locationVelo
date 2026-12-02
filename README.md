# Location de vélos

Application PHP MVC de gestion des comptes employés, des vélos et des demandes
de réservation.

## Installation

Prérequis : PHP 8.1+, Composer, MySQL (MAMP).

1. `composer install` — génère `vendor/` (chargement automatique des classes).
2. Crée la base : importe `script.sql` dans phpMyAdmin (onglet « Importer »).
3. `cp config/config.example.php config/config.php`, puis adapte le port et les identifiants MySQL si tu n'utilises pas MAMP.
4. Crée le premier compte administrateur. Génère d'abord un hash :

   ```sh
   php -r "echo password_hash('choisir-un-mot-de-passe', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   Puis insère le compte dans MySQL en remplaçant le hash et les informations :

   ```sql
   INSERT INTO users (firstname, lastname, login, password, role)
   VALUES ('Admin', 'Location', 'admin', 'COLLER_LE_HASH_ICI', 'admin');
   ```

5. Sers ce dossier avec PHP ou place-le dans le répertoire web de MAMP, puis
   ouvre `index.php?page=login`.

## Architecture (MVC)

Les contrôleurs sont dans `app/Controllers`, l'accès aux données dans
`app/Models`, les vues dans `app/Views` et la connexion PDO dans
`app/Database/Database.php`. Les photos des vélos sont enregistrées dans
`public/assets/img/bikes` ; elles sont limitées à 5 Mo et aux formats JPG, PNG et WEBP.
