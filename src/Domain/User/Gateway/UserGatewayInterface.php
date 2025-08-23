<?php

declare(strict_types=1);

namespace App\Domain\User\Gateway;

use App\Domain\User\Model\User;

interface UserGatewayInterface
{
    public function save(User $user): void;

    public function findByEmail(string $email): ?User;
}
