# Journal de travail : ETU5057


- **Nom et prénom** : RABARISON Tsiky Fameno
- **Numéro d'étudiant** : ETU5057
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/GracioF/cantine-s3--Rabarison---Ralison-.git
- **Binôme** : RALISON Anthoniaut Kalvarida (ETU4631)

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Création des routes de réservation et d'annulation | 5d8633d | N1-17 (réservation acceptée) et N2-10 (remboursement intégral) | Anthoniaut a relu : les règles sont bien prises en compte. |
| 2026-12-18 | Vérification des validations R1 et R2 |  | N1-05 et N1-11 : refus attendus obtenus. |  |
| 2026-12-18 | Réorganisation MVC : contrôleur, modèles de validation, disponibilité, tarification et annulation | Non commité — modifications locales | Vérifications automatisées : R1-R4, tarif R5-R7 (467 800 Ar), annulation R8 (remboursements intégral/partiel et refus) | Relecture croisée à effectuer par ETU4631. |

## Difficultés rencontrées

Les règles métier étaient initialement réparties entre le contrôleur et des fichiers hors des dossiers MVC. Elles ont été déplacées dans des modèles dédiés, puis les références et l’initialisation du contrôleur ont été mises à jour.

## Apprentissages

Les modèles regroupent ici les opérations et règles métier, le contrôleur orchestre les requêtes et la vue reste dédiée à l’affichage. Les tests en mémoire permettent de vérifier les seuils de dates, de capacité et de remboursement sans modifier la base de démonstration. La relecture croisée et le hash du commit restent à renseigner après validation et commit.
