<?php

declare(strict_types=1);

namespace App\Tests\User;

use App\Service\Connection\ConnectionInterface;
use PDO;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class UserTest extends WebTestCase
{
    private KernelBrowser $client;
    private \PDO $pdo;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $this->pdo = static::getContainer()->get('test.' . ConnectionInterface::class)->getConnection();

        // Crée la table users en mémoire
        $this->pdo->exec("DROP TABLE IF EXISTS users");
        $this->pdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                login TEXT NOT NULL,
                email TEXT NOT NULL,
                password TEXT NOT NULL
            )
        ");
    }

    public function testCreateUserSuccessful(): void
    {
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
