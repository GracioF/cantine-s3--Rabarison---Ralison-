<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Reservation;
use DateTime;

final class Disponibilite
{
    private const CAPACITE_JOURNALIERE = 120;

    public function __construct(private Reservation $reservations)
    {
    }

    public function verifierR3(string $dateJour, string $dateDebut): ?string
    {
        if (!ReglesReservation::dateValide($dateJour)) {
            return 'R3 : la date du jour doit respecter le format AAAA-MM-JJ.';
        }

        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);
        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < 2) {
            return 'R3 : le premier repas doit être prévu au moins 2 jours après la date du jour.';
        }

        return null;
    }

    public function verifierR4(string $debut, string $fin, int $couverts): ?string
    {
        $reservationsExistantes = $this->reservations->confirmeesChevauchant($debut, $fin);
        $jour = new DateTime($debut);
        $dernier = new DateTime($fin);

        while ($jour <= $dernier) {
            $date = $jour->format('Y-m-d');
            $dejaReserve = 0;

            foreach ($reservationsExistantes as $reservation) {
                if ($reservation['date_debut'] <= $date && $reservation['date_fin'] >= $date) {
                    $dejaReserve += (int) $reservation['couverts'];
                }
            }

            if ($dejaReserve + $couverts > self::CAPACITE_JOURNALIERE) {
                return 'R4 : la capacité de 120 couverts est dépassée le ' . $date . '.';
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}
