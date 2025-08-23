<?php

declare(strict_types=1);

namespace App\Tests\User;

use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;

final class UserTest extends AbstractTestUser
{
    public function testCreateUserSuccessful(): void
    {
        $user = $this->createTestUser();

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/users');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form([
            "user[login]" => 'login',
            "user[email]" => 'john.doe@email.fr',
            "user[password]" => '!Password1234',
        ]);
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->client->followRedirect();

        $this->assertSelectorExists('.alert-success');

        $user = $this->pdo
            ->query("SELECT * FROM users WHERE email='john.doe@email.fr'")
            ->fetch(PDO::FETCH_ASSOC);

        $this->assertIsArray($user);
        $this->assertArrayHasKey('id', $user);
        $this->assertSame('john.doe@email.fr', $user['email']);
    }

    #[DataProvider('invalidFormDataProvider')]
    public function testSubmitInvalidForm(string $email, string $login, string $password): void
    {
        $user = $this->createTestUser();

        $this->client->loginUser($user);

        $crawler = $this->client->request('GET', '/users');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form([
            "user[login]" => $login,
            "user[email]" => $email,
            "user[password]" => $password,
        ]);
        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);

        $this->assertSelectorExists('.text-error');
    }

    public static function invalidFormDataProvider(): iterable
    {
        yield 'Invalid email' => ['fail', 'login', '!Password1234'];
        yield 'Invalid login' => ['user@email.com', '', '!Password1234'];
        yield 'Invalid password blank' => ['user@email.com', 'login', ''];
        yield 'Invalid password format' => ['user@email.com', 'login', 'password'];
    }
}
