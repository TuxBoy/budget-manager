<?php

namespace App\Domain\User\Hasher;

interface HashUserPasswordInterface
{
    public function hash(string $plainPassword): string;

    public function verify(string $hashedPassword, string $plainPassword): bool;
}
