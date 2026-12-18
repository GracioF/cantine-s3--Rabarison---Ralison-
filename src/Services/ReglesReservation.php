<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Menu;
use DateTime;
use LogicException;

final class ReglesReservation
{
    public function verifierR1(Menu $menus, string $client, string $menu, string $couverts): ?string
    {
        $client = trim($client);
        if ($client === '' || mb_strlen($client, 'UTF-8') > 40) {
            return 'R1 : le nom doit contenir entre 1 et 40 caractères.';
        }
        if (!preg_match('/^[0-9]+$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : les couverts doivent être un entier entre 1 et 50.';
        }
        if (!$menus->existe($menu)) {
            return 'R1 : le menu choisi est inconnu.';
        }

        return null;
    }

    public function verifierR2(string $debut, string $fin): ?string
    {
        if (!self::dateValide($debut) || !self::dateValide($fin)) {
            return 'R2 : les dates doivent exister et respecter le format AAAA-MM-JJ.';
        }
        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas précéder la date de début.';
        }
        if (self::nombreJours($debut, $fin) + 1 > 5) {
            return 'R2 : la réservation ne peut pas dépasser 5 jours.';
        }

        return null;
    }

    public function calculerMontant(
        Menu $menus,
        string $menu,
        int $couverts,
        string $debut,
        string $fin,
        string $dateJour
    ): int {
        $prixCouvert = $menus->prix($menu);
        if ($prixCouvert === null) {
            throw new LogicException('Impossible de calculer le montant : le menu est inconnu.');
        }

        $nombreRepas = $couverts * (self::nombreJours($debut, $fin) + 1);
        $montant = $nombreRepas * $prixCouvert;
        $ecart = self::nombreJours($dateJour, $debut);

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }
        if ($nombreRepas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        return intdiv($montant + 99, 100) * 100;
    }

    public function verifierAnnulation(?array $reservation, string $dateJour): ?string
    {
        if ($reservation === null || $reservation['statut'] !== 'confirmee' || !self::dateValide($dateJour)) {
            return 'R8 : réservation inconnue, déjà annulée ou date du jour invalide.';
        }
        if (self::nombreJours($dateJour, $reservation['date_debut']) < 0) {
            return 'R8 : la réservation a déjà commencé, annulation refusée.';
        }

        return null;
    }

    public function calculerRemboursement(array $reservation, string $dateJour): int
    {
        $ecart = self::nombreJours($dateJour, $reservation['date_debut']);
        $montant = (int) $reservation['montant'];

        if ($ecart >= 7) {
            return $montant;
        }
        if ($ecart >= 3) {
            return intdiv($montant * 50, 100);
        }

        return 0;
    }

    public static function dateValide(string $date): bool
    {
        $objet = DateTime::createFromFormat('!Y-m-d', $date);

        return $objet !== false && $objet->format('Y-m-d') === $date;
    }

    private static function nombreJours(string $debut, string $fin): int
    {
        $a = new DateTime($debut);
        $b = new DateTime($fin);

        return (int) $a->diff($b)->format('%r%a');
    }
}
