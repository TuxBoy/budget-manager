<?php

declare(strict_types=1);

namespace App\Infrastructure\User\Model;

final class User
{
    public function __construct(
        private readonly string $login,
        private readonly string $email,
        private readonly string $password,
    ){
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
