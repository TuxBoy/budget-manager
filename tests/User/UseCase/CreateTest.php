<?php
declare(strict_types=1);

namespace App\Tests\User\UseCase;

use App\Domain\User\Hasher\HashUserPasswordInterface;
use App\Domain\User\Input\CreateInput;
use App\Domain\User\UseCase\Create;
use App\Tests\User\InMemory\InMemoryUserGateway;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CreateTest extends TestCase
{
    private InMemoryUserGateway $userGateway;

    protected function setUp(): void
    {
        $this->userGateway = new InMemoryUserGateway();

        $this->hasher = new class implements HashUserPasswordInterface {
            public function hash(string $plainPassword): string
            {
                return $plainPassword;
            }

            public function verify(string $hashedPassword, string $plainPassword): bool
            {
                return $hashedPassword === $plainPassword;
            }
        };
    }

    public function testSuccessful(): void
    {
        $useCase = new Create(userGateway: $this->userGateway, hashUserPassword: $this->hasher);

        $useCase(CreateInput::create('login', 'email@email.com', 'P@ssw0rd'));

        $this->assertCount(1, $this->userGateway->users);
    }

    #[DataProvider('invalidFormDataProvider')]
    public function testFail(string $email, string $login, string $password, string $errorMessage): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($errorMessage);

        $useCase = new Create(userGateway: $this->userGateway, hashUserPassword: $this->hasher);

        $useCase(CreateInput::create($login, $email, $password));
    }

    public static function invalidFormDataProvider(): iterable
    {
        yield 'invalid email' => ['fail', 'login', '!Password1234', 'Invalid email'];
        yield 'Login is empty' => ['email@email.com', '', '!Password1234', 'Login is required'];
        yield 'Invalid password format' => ['email@email.com', 'login', 'password', 'Le mot de passe doit contenir au moins une majuscule'];
    }
}
