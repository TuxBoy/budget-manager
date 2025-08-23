<?php

declare(strict_types=1);

namespace App\Domain\User\Model;

final class User
{

    public function __construct(
        private readonly string $login,
        private readonly string $email,
        private readonly string $password,
        private readonly ?int $id = null,
        private ?\DateTimeImmutable $createdAt = null,
        private ?\DateTimeImmutable $updatedAt = null,
    ){
    }

    public function id(): int
    {
        return $this->id;
    }

    public function login(): string
    {
        return $this->login;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function password(): string
    {
        return $this->password;
    }
}
