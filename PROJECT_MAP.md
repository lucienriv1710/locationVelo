# PROJECT_MAP — Location de vélos

Index du projet : à consulter avant chaque tâche, à mettre à jour après chaque modification validée.

## Contexte

TP PHP orienté objet : MVC, Singleton (connexion BDD), AJAX, responsive.
Deux interfaces : publique (citoyens qui réservent, sans compte) et tableau de bord employés (authentification).
Sujet complet : `location_de_velos.pdf`.

## Fichiers

### Racine
| Fichier | Rôle |
|---|---|
| `index.php` | Point d'entrée unique. `session_start()`, `require_once` de toutes les classes, puis `switch` sur `$_GET['page']` vers le bon contrôleur (voir Routes). Page par défaut : `home` (accueil public). |
| `script.sql` | Script SQL utilisé : crée la base `location_velo` et les 3 tables (InnoDB). |
| `composer.json` / `composer.lock` | Autoload PSR-4 `App\` → `app/`. Aucune dépendance externe. ⚠ `index.php` n'utilise pas `vendor/autoload.php` (il fait des `require_once`). |
| `.gitignore` | Exclut `/vendor/` et `/config/config.php`. |
| `README.md` | Installation (composer, import `script.sql`, config, création de l'admin par hash + INSERT, lancement) + architecture. |
| `location_de_velos.pdf` | Sujet du TP. |

### `config/`
| Fichier | Rôle |
|---|---|
| `config/config.example.php` | Modèle suivi par git (valeurs MAMP par défaut). À copier en `config/config.php`. |
| `config/config.php` | Config locale, **ignorée par git**. Retourne `['db' => host, port, name, user, password, charset]`. Lue par `Database.php`. |

### `app/Database/` et `app/Core/`
| Fichier | Rôle |
|---|---|
| `app/Database/Database.php` | `App\Database\Database` : connexion PDO en Singleton (`getInstance()`, `getConnection()`). Lit `config/config.php`. Requêtes préparées réelles (`EMULATE_PREPARES` = false). |
| `app/Core/Auth.php` | `App\Core\Auth` (statique) : `isAuthenticated()`, `isAdmin()`, `requireLogin()` (redirige vers `?page=login`), `requireAdmin()` (403 si pas admin). Session : `$_SESSION['user'] = [id, nom, role]`. |

### `app/Models/` (accès aux tables, chacun récupère le PDO du Singleton)
| Fichier | Méthodes |
|---|---|
| `User.php` | `findByLogin($login)`, `all()`, `create($firstname, $lastname, $login, $password, $role)` (hash `password_hash`), `delete($id)`. |
| `Bike.php` | `all()`, `available()` (vélos dispo), `findAvailable($id)`, `exists($registrationNumber)`, `create($registrationNumber, $available, $photo)`. |
| `Reservation.php` | `pending()` (en attente + immatriculation du vélo, tri `res_date` ASC), `setStatus($id, $status, $processedBy)` (accepted/rejected, seulement si pending), `delete($id)`, `bookedPeriods($bikeId)` (périodes en attente/acceptées à venir), `createIfFree(...)` (transaction + verrou `FOR UPDATE` sur le vélo, refuse si chevauchement avec une réservation en attente ou acceptée, génère `res_num` = `RES-AAAAMMJJ-XXXXXX` et le retourne, `null` si pris), `findByNumber($resNum)`. |

### `app/Controllers/`
| Fichier | Rôle |
|---|---|
| `AuthController.php` | `login()` (GET formulaire / POST `password_verify` + `session_regenerate_id`), `logout()` (POST uniquement, détruit session + cookie). |
| `UserController.php` | `index()` : liste + création de compte (connecté ; seul l'admin choisit le rôle). `delete()` : admin, POST, interdit de supprimer son propre compte. |
| `BikeController.php` | `index()` : liste + enregistrement d'un vélo (immatriculation unique ≤ 50, dispo, photo JPG/PNG/WEBP ≤ 5 Mo, nom aléatoire, enregistrée dans `public/assets/img/bikes`). |
| `ReservationController.php` | `index()` : réservations en attente. `process()` : POST valider/refuser. `delete()` : admin, POST. |
| `PublicController.php` | Interface citoyens, sans connexion. `home()` : vélos disponibles. `reserve()` : formulaire (nom, e-mail, dates en journées entières) + validation + `createIfFree`, puis redirection vers la confirmation. `confirmation()` : affiche la réservation dont le numéro est dans `$_SESSION['last_reservation']` (sinon retour à l'accueil). |

### `app/Views/`
| Fichier | Rôle |
|---|---|
| `layouts/public_menu.php` | Menu public : Vélos disponibles, Espace employés. |
| `layouts/menu.php` | Menu employés : Réservations, Vélos, Comptes, nom connecté, bouton déconnexion (POST). |
| `admin/Login.php` | Formulaire de connexion employé. |
| `admin/Reservation.php` | Tableau des demandes en attente (dates formatées), boutons Valider/Refuser, Supprimer si admin. |
| `admin/Bike.php` | Formulaire d'ajout de vélo (`enctype="multipart/form-data"` pour l'envoi de la photo) + liste avec photo. |
| `admin/Users.php` | Liste des comptes (Supprimer si admin) + formulaire de création. |
| `public/Home.php` | Liste des vélos disponibles (photo, immatriculation, lien Réserver). |
| `public/Reserve.php` | Formulaire de réservation, erreurs, périodes déjà réservées du vélo. |
| `public/Confirmation.php` | Numéro de réservation, vélo, dates, demandeur, statut. |

Les vues sont des pages HTML complètes (pas de gabarit commun) et n'utilisent pas encore `style.css`.

### `public/`
| Fichier / dossier | Rôle |
|---|---|
| `public/assets/css/style.css` | CSS natif responsive (mobile first). Variables `:root`, `.container`, `.header`/`.nav`, `.grid` (1 → 2 cols ≥ 768px → 3 cols ≥ 1024px), `.card`, formulaires, `.btn`/`.btn-danger`, `.table-wrapper`, `.alert`, `.badge-pending/accepted/rejected`. **Relié à aucune page.** |
| `public/assets/img/bikes/` | Photos des vélos uploadées par `BikeController`. |
| `public/assets/js/` | Prévu pour l'AJAX — vide. |

## Base de données (`location_velo`, `script.sql`)

| Table | Colonnes principales | Notes |
|---|---|---|
| `users` | `user_id`, `firstname`, `lastname`, `login` (VARCHAR 100, unique), `password` (hash), `role` (`admin` / `employee`) | Personnel uniquement. `admin` = employé + droit de suppression. |
| `bikes` | `bike_id`, `registration_number` (VARCHAR 50), `availability` (TINYINT), `photo` | Unicité de l'immatriculation vérifiée en PHP, pas en SQL. |
| `reservations` | `res_id` (PK auto), `res_num` (VARCHAR 20, unique), `bike_id`, `citizen_name`, `citizen_email`, `res_date`, `start_date`, `end_date`, `status` (`pending`/`accepted`/`rejected`), `processed_by` | FK `bike_id` → `bikes`, `processed_by` → `users` (`ON DELETE SET NULL`). Le citoyen est stocké dans la réservation (pas de table clients). |

Compte admin : créé à la main (hash `password_hash` + `INSERT`), voir README.

## Routes (`index.php?page=…`)

| `page` | Méthode | Contrôleur | Accès |
|---|---|---|---|
| `home` (défaut) | GET | `PublicController::home` | public |
| `reserve` | GET / POST | `PublicController::reserve` | public |
| `confirmation` | GET | `PublicController::confirmation` | public (session) |
| `login` | GET / POST | `AuthController::login` | public |
| `logout` | POST | `AuthController::logout` | connecté |
| `reservations` | GET | `ReservationController::index` | connecté |
| `reservation_process` | POST | `ReservationController::process` | connecté |
| `reservation_delete` | POST | `ReservationController::delete` | admin |
| `bikes` | GET / POST | `BikeController::index` | connecté |
| `users` | GET / POST | `UserController::index` | connecté |
| `user_delete` | POST | `UserController::delete` | admin |
| autre | — | 404 « Page introuvable » | — |

## Avancement (≈ 100 % du périmètre)

- ✅ Setup : base, MVC, Singleton, Composer, config.
- ✅ Tableau de bord : connexion, comptes, vélos (upload photo corrigé), réservations en attente, valider/refuser, suppressions admin.
- ✅ Interface publique : accueil avec vélos disponibles, réservation avec vérification des chevauchements, confirmation avec `res_num` unique.
- ⛔ Recherche dynamique AJAX : **hors périmètre** (décision du 2026-12-02).
- ⛔ CSS / responsive : **hors périmètre** (décision du 2026-12-02). `style.css` existe mais n'est relié à aucune page.

Points à corriger :
- Pas de jeton CSRF sur les formulaires POST.

## Dernières modifications

| Date | Fichier | Résumé |
|---|---|---|
| 2026-12-03 | `PublicController.php`, `Views/public/*`, `layouts/public_menu.php`, `Bike.php`, `Reservation.php`, `index.php` | Interface publique : accueil, réservation (anti-chevauchement), confirmation. Page par défaut → `home`. |
| 2026-12-02 | `PROJECT_MAP.md` | CSS / responsive retiré du périmètre, avancement recalculé (≈ 70 %). |
| 2026-12-02 | `PROJECT_MAP.md` | AJAX retiré du périmètre, avancement recalculé (≈ 65 %). |
| 2026-12-02 | `app/Views/admin/Bike.php` | Ajout de `enctype="multipart/form-data"` au formulaire : la photo est enfin envoyée au serveur. |
| 2026-12-02 | `PROJECT_MAP.md` | Réécriture complète d'après le code actuel (contrôleurs, modèles, vues, routes, nouveau schéma SQL, avancement). |
| 2026-12-02 | `BikeController.php`, `admin/Bike.php`, `README.md` | Commit `cd92aaa` : photos déplacées de `assets/img/bikes` vers `public/assets/img/bikes`. |
| 2026-11-27 | branche `lucien` (fusionnée) | « bigmodifs » : `index.php` routeur, `Auth`, modèles, contrôleurs, vues admin, nouveau `script.sql` (citoyen dans la réservation), suppression de `Database/`. |
| 2026-11-26 | `public/assets/css/style.css` | Création du CSS natif responsive (pas de Bootstrap). |
| 2026-11-26 | `config/`, `.gitignore`, `README.md` | `config.example.php`, `config.php` ignoré par git, section Installation. |
| 2026-11-26 | `PROJECT_MAP.md` | Création de l'index du projet. |
