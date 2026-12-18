<?php

declare(strict_types=1);

namespace App\Models;

use LogicException;

final class Tarification
{
    public function calculer(
        Menu $menus,
        string $menu,
        int $couverts,
        string $debut,
        string $fin,
        string $dateJour
    ): int {
        $prixUnitaire = $menus->prix($menu);
        if ($prixUnitaire === null) {
            throw new LogicException('Impossible de calculer le montant : le menu est inconnu.');
        }

        $jours = ValidationReservation::nombreJours($debut, $fin) + 1;
        $repas = $couverts * $jours;
        $base = $repas * $prixUnitaire;
        $ecart = ValidationReservation::nombreJours($dateJour, $debut);

        $montant = $base;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($base * 10, 100);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        return intdiv($montant + 99, 100) * 100;
    }
}
