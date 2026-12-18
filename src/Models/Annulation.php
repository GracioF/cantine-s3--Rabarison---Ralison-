<?php

declare(strict_types=1);

namespace App\Models;

final class Annulation
{
    public function verifier(?array $reservation, string $dateJour): ?string
    {
        if (
            $reservation === null
            || $reservation['statut'] !== 'confirmee'
            || !ValidationReservation::dateValide($dateJour)
        ) {
            return 'R8 : réservation inconnue, déjà annulée ou date du jour invalide.';
        }
        if (ValidationReservation::nombreJours($dateJour, $reservation['date_debut']) < 0) {
            return 'R8 : la réservation a déjà commencé, annulation refusée.';
        }

        return null;
    }

    public function calculerRemboursement(array $reservation, string $dateJour): int
    {
        $ecart = ValidationReservation::nombreJours($dateJour, $reservation['date_debut']);
        $montant = (int) $reservation['montant'];

        if ($ecart >= 7) {
            return $montant;
        }
        if ($ecart >= 3) {
            return intdiv($montant * 50, 100);
        }

        return 0;
    }
}
