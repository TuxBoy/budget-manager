<?php

declare(strict_types=1);

namespace App\Domain\User\Gateway;

use App\Infrastructure\User\Model\User;

interface UserGatewayInterface
{
    public function save(User $user): void;
}
