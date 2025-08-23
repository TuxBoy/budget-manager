<?php

declare(strict_types=1);

namespace App\Service\Connection;

use PDO;

final class PDOConnection implements ConnectionInterface
{
    private PDO $pdo;

    public function __construct(string $dsn)
    {
        $this->pdo = new PDO($dsn);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function insert(string $query, array $data = []): bool
    {
        $statement = $this->pdo->prepare($query);

        return $statement->execute($data);
    }

    public function query(string $query, array $data = []): array
    {
        $statement = $this->pdo->prepare($query);

        $statement->execute($data);

        $result = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new \RuntimeException('No result found');
        }

        return $result;
    }
}
