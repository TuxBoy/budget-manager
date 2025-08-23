<?php
declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Domain\User\Model\User as DomainUser;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    public function __construct(private readonly DomainUser $user)
    {
    }

    public function eraseCredentials(): void
    {

    }

    public function getUserIdentifier(): string
    {
        return $this->user->email();
    }

    public function login(): string
    {
        return $this->user->login();
    }

    public function getPassword(): ?string
    {
        return $this->user->password();
    }

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }
}
