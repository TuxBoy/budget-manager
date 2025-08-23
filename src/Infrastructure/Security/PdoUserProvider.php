<?php
declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Service\Connection\ConnectionInterface;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

final class PdoUserProvider implements UserProviderInterface
{
    public function __construct(private readonly UserGatewayInterface $userGateway)
    {
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $user = $this->userGateway->findByEmail($identifier);

        if (!$user) {
            throw new UserNotFoundException(sprintf('User with email "%s" not found', $identifier));
        }

        return new User($user);
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        return $this->loadUserByIdentifier($user->getUserIdentifier());
    }

    public function supportsClass(string $class): bool
    {
        return User::class === $class;
    }
}
