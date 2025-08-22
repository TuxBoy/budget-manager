<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Gateway\UserGatewayInterface;
use App\Domain\User\Hasher\HashUserPasswordInterface;
use App\Domain\User\Input\CreateInput;
use App\Infrastructure\User\Model\User;
use Assert\Assertion;
use Assert\AssertionFailedException;

final readonly class Create
{
    public function __construct(
        private UserGatewayInterface $userGateway,
        private HashUserPasswordInterface $hashUserPassword,
    ) {
    }

    public function __invoke(CreateInput $input): void
    {
        try {
            $this->validate($input);

            $user = new User(
                login: $input->login,
                email: $input->email,
                password: $this->hashUserPassword->hash($input->password),
            );

            $this->userGateway->save($user);
        } catch (AssertionFailedException $exception) {
            throw new \InvalidArgumentException($exception->getMessage(), previous: $exception);
        }
    }

    private function validate(CreateInput $input): void
    {
        Assertion::email($input->email, 'Invalid email');
        Assertion::notBlank($input->login, 'Login is required');
        Assertion::minLength($input->password, 8, 'Le mot de passe doit contenir au moins 8 caractères');
        Assertion::regex($input->password, '/[A-Z]/', 'Le mot de passe doit contenir au moins une majuscule');
        Assertion::regex($input->password, '/[a-z]/', 'Le mot de passe doit contenir au moins une minuscule');
        Assertion::regex($input->password, '/\d/', 'Le mot de passe doit contenir au moins un chiffre');
        Assertion::regex($input->password, '/[\W]/', 'Le mot de passe doit contenir au moins un caractère spécial');
    }
}
