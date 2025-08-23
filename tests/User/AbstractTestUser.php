<?php
declare(strict_types=1);

namespace App\Tests\User;

use App\Domain\User\Model\User;
use App\Infrastructure\Security\User as SecurityUser;
use App\Service\Connection\ConnectionInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

abstract class AbstractTestUser extends WebTestCase
{
    protected KernelBrowser $client;
    protected \PDO $pdo;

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

    protected function createTestUser(
        string $login = 'user',
        string $email = 'user@email.com',
        string $plainPassword = 'Password123!'
    ): SecurityUser {
        // ⚡ Utiliser le password hasher de Symfony
        $hasher = self::getContainer()->get('security.password_hasher');

        $hashedPassword = $hasher->hashPassword(
            new SecurityUser(new User(login: $login, email: $email, password: '')), $plainPassword
        );

        $stmt = $this->pdo->prepare("
            INSERT INTO users (login, email, password) VALUES (:login, :email, :password)
        ");
        $stmt->execute([
            ':login' => $login,
            ':email' => $email,
            ':password' => $hashedPassword,
        ]);

        return new SecurityUser(new User(login: $login, email: $email, password: $hashedPassword, id: 1));
    }
}
