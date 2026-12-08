# Location de vélos

Application PHP MVC (POO, Singleton) : interface publique de réservation de vélos
et tableau de bord des employés (comptes, vélos, réservations).

## Installation (MAMP)

Prérequis : PHP 8.1+, Composer, MAMP (MySQL sur le port 8889, root / root).

1. `composer install` (ou `composer dump-autoload`) : génère `vendor/autoload.php`.
2. Crée la base : importe `script.sql` dans phpMyAdmin (onglet « Importer »).
3. Identifiants MySQL : directement dans `src/Models/Database.php`, comme dans le cours.
4. Crée le premier compte administrateur. Génère d'abord un hash :

   ```sh
   php -r "echo password_hash('choisir-un-mot-de-passe', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   Puis insère le compte dans MySQL :

   ```sql
   INSERT INTO users (firstname, lastname, login, password, role)
   VALUES ('Admin', 'Location', 'admin', 'COLLER_LE_HASH_ICI', 'admin');
   ```

5. Ouvre `http://localhost:8888/projet-location-velo/locationVelo/Public/`.

## Architecture

```
Public/index.php          point d'entrée + routeur (index.php?url=…)
Public/assets/            CSS et photos des vélos (img/bikes)
src/Controllers/          AuthControllers, BikeControllers, ReservationControllers, UserControllers
src/Models/               Database (Singleton), objets (Bike, User, Reservation) et Repository (requêtes SQL)
src/Helper/functions.php  render() (vue + layout) et hydrate()
src/Helper/Auth.php       connexion obligatoire / droits admin
src/Views/                layout.php, errors/404.php, auth/, bike/, reservation/, user/
```

## Base de données (`location_velo`, `script.sql`)

| Table | Colonnes principales |
|---|---|
| `users` | `user_id`, `firstname`, `lastname`, `login` (unique), `password` (hash), `role` (`admin` / `employee`) |
| `bikes` | `bike_id`, `registration_number`, `availability`, `photo` |
| `reservations` | `res_id`, `res_num` (unique), `bike_id`, `citizen_name`, `citizen_email`, `res_date`, `start_date`, `end_date`, `status` (`pending` / `accepted` / `rejected`), `processed_by` |

## Routes (`index.php?url=…`)

| `url` | Contrôleur | Accès |
|---|---|---|
| `accueil` (défaut) | `BikeControllers::accueil` | public |
| `reserve` | `ReservationControllers::reserve` | public |
| `confirmation` | `ReservationControllers::confirmation` | public |
| `login` / `logout` | `AuthControllers` | public / connecté |
| `reservations`, `reservation_process` | `ReservationControllers` | connecté |
| `reservation_delete` | `ReservationControllers::delete` | admin |
| `bikes` | `BikeControllers::index` | connecté |
| `users` | `UserControllers::index` | connecté |
| `user_delete` | `UserControllers::delete` | admin |
| autre | `BikeControllers::pageErreur` (404) | — |
