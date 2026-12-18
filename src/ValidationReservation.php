<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class ValidationReservation
{
    public static function verifierR1(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        $client = trim($client);
        if ($client === '' || mb_strlen($client, 'UTF-8') > 40) {
            return 'R1 : le nom doit contenir entre 1 et 40 caractères.';
        }
        if (!preg_match('/^[0-9]+$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : les couverts doivent être un entier entre 1 et 50.';
        }
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :menu');
        $stmt->execute([':menu' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : le menu choisi est inconnu.';
        }
        return null;
    }

    public static function dateValide(string $date): bool
    {
        $objet = DateTime::createFromFormat('!Y-m-d', $date);
        return $objet !== false && $objet->format('Y-m-d') === $date;
    }

    public static function nombreJours(string $debut, string $fin): int
    {
        $a = new DateTime($debut);
        $b = new DateTime($fin);
        return (int) $a->diff($b)->format('%r%a');
    }

    public static function verifierR2(string $debut, string $fin): ?string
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
}