<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Reservation
{
    public function __construct(private PDO $pdo)
    {
    }

    public function toutes(): array
    {
        return $this->pdo
            ->query('SELECT * FROM reservations ORDER BY date_debut, id')
            ->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        return $reservation === false ? null : $reservation;
    }

    public function confirmeesChevauchant(string $debut, string $fin): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT date_debut, date_fin, couverts
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :fin
               AND date_fin >= :debut"
        );
        $stmt->execute([
            ':debut' => $debut,
            ':fin' => $fin,
        ]);

        return $stmt->fetchAll();
    }

    public function creer(
        string $client,
        string $menu,
        int $couverts,
        string $debut,
        string $fin,
        int $montant,
        string $dateJour
    ): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO reservations
             (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :date_jour)"
        );
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':debut' => $debut,
            ':fin' => $fin,
            ':montant' => $montant,
            ':date_jour' => $dateJour,
        ]);
    }

    public function annuler(int $id, string $dateJour, int $remboursement): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date_jour, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date_jour' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => $id,
        ]);
    }
}
