<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Domain\User\Input\CreateInput;
use App\Infrastructure\User\Model\User;

final readonly class Create
{
    public function __construct(private UserGatewayInterface $userGateway)
    {
    }

    public function __invoke(CreateInput $input): void
    {
        $user = new User(username: $input->username, email: $input->email, password: $input->password);

        $this->userGateway->save($user);
    }
}
