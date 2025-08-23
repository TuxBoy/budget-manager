<?php

declare(strict_types=1);

namespace App\Infrastructure\User\Gateway;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Domain\User\Model\User;
use App\Service\Connection\ConnectionInterface;

final readonly class UserGateway implements UserGatewayInterface
{
    public function __construct(private ConnectionInterface $pdoConnection)
    {
    }

    public function save(User $user): void
    {
        $this->pdoConnection->insert('INSERT INTO users (login, email, password) VALUES (:login, :email, :password)', [
            'login' => $user->login(),
            'email' => $user->email(),
            'password' => $user->password(),
        ]);
    }

    public function findByEmail(string $email): ?User
    {
        $query = '
            SELECT
                id AS id,
                email AS email,
                login AS login,
                password AS password
            FROM users u
            WHERE email = :email'
        ;

        try {
            $user = $this->pdoConnection->query($query, [':email' => $email]);
            return new User(...$user);
        } catch (\RuntimeException) {
            return null;
        }
    }
}
