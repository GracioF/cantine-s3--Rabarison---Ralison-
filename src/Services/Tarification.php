<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Tarification
{
    public static function calculer(PDO $pdo, string $menu, int $couverts, string $debut, string $fin, string $dateJour): int
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :menu');
        $stmt->execute([':menu' => $menu]);
        $prixUnitaire = (int) $stmt->fetchColumn();

        $dateDebut = new DateTime($debut);
        $dateFin = new DateTime($fin);
        $jours = (int) $dateDebut->diff($dateFin)->format('%a') + 1;
        $repas = $couverts * $jours;
        $base = $repas * $prixUnitaire;
        $dateActuelle = new DateTime($dateJour);
        $ecart = (int) $dateActuelle->diff($dateDebut)->format('%r%a');

        // R5 : majoration de 10 % si le début est dans 2 à 4 jours.
        $montant = $base;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($base * 10, 100);
        }

        // R6 : remise de 10 % à partir de 100 repas.
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine supérieure.
        return intdiv($montant + 99, 100) * 100;
    }
}
