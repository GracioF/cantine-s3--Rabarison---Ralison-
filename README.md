# Cantine Tsara Sakafo : projet de départ (TP S3)

Site de réservation de repas pour la cantine Tsara Sakafo, à Antananarivo.
Une seule page : un formulaire et la liste des réservations.

**L'énoncé du TP est dans [`ENONCE.md`](ENONCE.md).** Commencez par le lire en entier.

## Démarrer

```bash
composer install        # installe Flight
php bin/init-db.php     # crée la base data/cantine.db avec les données de démonstration
composer start          # lance le site sur http://localhost:8000
```

Pour repartir des données d'origine, relancez `php bin/init-db.php`.

## Architecture MVC

```
public/index.php                         routes Flight et initialisation
public/assets/style.css                  styles de la page
src/Controllers/ReservationController.php contrôleur des réservations
src/Models/Menu.php                      accès aux menus
src/Models/Reservation.php               accès aux réservations
src/Models/ValidationReservation.php     validation des saisies et dates (R1-R2)
src/Models/Disponibilite.php             contrôle du délai et des places (R3-R4)
src/Models/Tarification.php              calcul du montant (R5-R7)
src/Models/Annulation.php                contrôle d'annulation et remboursement (R8)
src/Database.php                         connexion à la base SQLite
views/accueil.php                        vue (formulaire + liste)
schema.sql, seed.sql                     structure et données de démonstration
bin/init-db.php                          recrée la base
modeles/, journal/                       modèles de journaux et journaux du binôme
ENONCE.md, AIDE-GIT.md, NOTES.md          sujet et documentation du projet
```

Les routes de `public/index.php` délèguent les requêtes au contrôleur. Celui-ci utilise les modèles pour lire et écrire les données, puis transmet les données nécessaires à la vue. Les règles métier de validation, disponibilité, tarification et annulation sont réparties dans leurs modèles dédiés. Le dossier `views/` contient uniquement les fichiers d'affichage.

## Prérequis

PHP 8.1 ou plus (avec les extensions `pdo_sqlite` et `mbstring`), Composer, Git.
