<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Disponibilite
{
    public static function verifierR3(string $dateJour, string $dateDebut): ?string
    {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);
        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < 2) {
            return 'R3 : le premier repas doit être prévu au moins 2 jours après la date du jour.';
        }
        return null;
    }

    public static function verifierR4(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $jour = new DateTime($debut);
        $dernier = new DateTime($fin);
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );

        while ($jour <= $dernier) {
            $date = $jour->format('Y-m-d');
            $stmt->execute([':jour' => $date]);
            $dejaReserve = (int) $stmt->fetchColumn();
            if ($dejaReserve + $couverts > 120) {
                return 'R4 : la capacité de 120 couverts est dépassée le ' . $date . '.';
            }
            $jour->modify('+1 day');
        }
        return null;
    }
}
