<?php
declare(strict_types=1);

namespace App\Tests\User\InMemory;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Domain\User\Model\User;

final class InMemoryUserGateway implements UserGatewayInterface
{
    public array $users = [];


    public function save(User $user): void
    {
        $this->users[] = $user;
    }

    public function findByEmail(string $email): ?User
    {
        return array_filter($this->users, static fn(User $user) => $user->email() === $email)[0] ?? null;
    }
}
