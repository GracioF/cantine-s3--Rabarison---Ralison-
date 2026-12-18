<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Menu
{
    public function __construct(private PDO $pdo)
    {
    }

    public function tous(): array
    {
        return $this->pdo
            ->query('SELECT code, libelle, prix FROM menus ORDER BY prix')
            ->fetchAll();
    }

    public function existe(string $code): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $code]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function prix(string $code): ?int
    {
        $stmt = $this->pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $code]);
        $prix = $stmt->fetchColumn();

        return $prix === false ? null : (int) $prix;
    }
}
