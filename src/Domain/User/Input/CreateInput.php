<?php

declare(strict_types=1);

namespace App\Domain\User\Input;

final class CreateInput
{
    public ?string $login = null;

    public ?string $email = null;

    public ?string $password = null;

    public static function create(string $login, string $email, string $password): self
    {
        $input = new self();
        $input->login = $login;
        $input->email = $email;
        $input->password = $password;

        return $input;
    }
}
