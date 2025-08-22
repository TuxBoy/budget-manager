<?php

declare(strict_types=1);

namespace App\Infrastructure\User\Gateway;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Infrastructure\User\Model\User;
use App\Service\Connection\ConnectionInterface;

final class UserGateway implements UserGatewayInterface
{
    public function __construct(private readonly ConnectionInterface $pdoConnection)
    {
    }

    public function save(User $user): void
    {
        $this->pdoConnection->insert('INSERT INTO users (username, email, password) VALUES (:username, :email, :password)', [
            'username' => $user->username(),
            'email' => $user->email(),
            'password' => $user->password(),
        ]);
    }
}
