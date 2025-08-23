<?php
declare(strict_types=1);

namespace App\Tests\User\Security;

use App\Tests\User\AbstractTestUser;
use Symfony\Component\HttpFoundation\Response;

final class LoginUserTest extends AbstractTestUser
{
    public function testSuccessful(): void
    {
        $this->createTestUser();

        $crawler = $this->client->request('GET', '/login');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form([
            'email' => 'user@email.com',
            'password' => 'Password123!',
        ]);

        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
    }

    public function testFailed(): void
    {
        $crawler = $this->client->request('GET', '/login');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form([
            'email' => 'user@email.com',
            'password' => 'unknown',
        ]);

        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);

        $this->client->followRedirect();

        $this->assertSelectorTextContains('html', 'Invalid credentials.');
    }
}
