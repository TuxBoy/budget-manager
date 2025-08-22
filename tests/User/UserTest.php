<?php

declare(strict_types=1);

namespace App\Tests\User;

use App\Service\Connection\ConnectionInterface;
use PDO;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class UserTest extends WebTestCase
{
    private KernelBrowser $client;
    private \PDO $pdo;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $this->pdo = static::getContainer()->get('test.' . ConnectionInterface::class)->getConnection();

        // Crée le schéma en mémoire
        $this->pdo->exec("
            CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT NOT NULL,
                password TEXT NOT NULL,
                username TEXT NOT NULL
            );
        ");
    }

    public function testCreateUserSuccessful(): void
    {
        $crawler = $this->client->request('POST', '/users', [
            'email' => 'john.doe@email.fr',
            'password' => 'password',
            'username' => 'username',
        ]);

        $this->assertResponseIsSuccessful();

        $this->client->submitForm('Create');
        //$this->client->followRedirect();

        $user = $this->pdo->query("SELECT * FROM users WHERE email='john.doe@email.fr'")->fetch(PDO::FETCH_ASSOC);

        $this->assertArrayHasKey('id', $user);
        $this->assertSame('john.doe@email.fr', $user['email']);
    }
}
