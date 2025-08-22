<?php
declare(strict_types=1);

namespace App\Tests\User\InMemory;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Infrastructure\User\Model\User;

final class InMemoryUserGateway implements UserGatewayInterface
{
    public array $users = [];


    public function save(User $user): void
    {
        $this->users[] = $user;
    }
}
