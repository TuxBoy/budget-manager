<?php

declare(strict_types=1);

namespace App\Domain\User\Input;

final readonly class CreateInput
{
    public function __construct(
        public string $username,
        public string $email,
        public string $password,
    ) {
    }
}
