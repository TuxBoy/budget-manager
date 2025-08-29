<?php
declare(strict_types=1);

namespace App\Tests\Budget;

use App\Tests\User\AbstractTestUser;

final class BudgetTest extends AbstractTestUser
{
    public function testDisplayFormSuccessful(): void
    {
        $this->client->loginUser($this->createTestUser());

        $crawler = $this->client->request('GET', '/budgets');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h2', 'Ajouter mon budget');
    }

    public function testAddBudgetSuccessful(): void
    {
        $this->client->loginUser($this->createTestUser());

        $crawler = $this->client->request('GET', '/budgets');

        $this->assertResponseIsSuccessful();

        $form = $crawler->filter('form')->form([
            'budget[baseSalary]' => '1000',
            'budget[paymentAt]' => '31',
            'budget[expenses][0][label]' => 'label',
            'budget[expenses][0][amount]' => 100,
            'budget[expenses][0][createdAt]' => '2023-01-01',
        ]);

        $this->client->submit($form);

        $this->assertResponseStatusCodeSame(302);

        $this->client->followRedirect();

        $this->assertSelectorExists('.alert-success');
        $this->assertSelectorTextContains('.alert-success', 'Budget créé avec succès');
    }
}
