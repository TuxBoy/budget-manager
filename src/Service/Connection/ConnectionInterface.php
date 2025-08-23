<?php

declare(strict_types=1);

namespace App\Service\Connection;

interface ConnectionInterface
{
    public function getConnection(): \PDO;

    public function insert(string $query, array $data = []): bool;

    public function query(string $query, array $data = []): array;
}
