<?php
declare(strict_types=1);

namespace App\Tests\Budget\UseCase;

use App\Domain\Budget\Input\AddBudgetInput;
use App\Domain\Budget\Input\AddExpenseInput;
use App\Domain\Budget\UseCase\AddBudget;
use App\Tests\Budget\InMemory\InMemoryBudgetGateway;
use PHPUnit\Framework\TestCase;

final class AddBudgetTest extends TestCase
{
    private InMemoryBudgetGateway $gateway;

    protected function setUp(): void
    {
        $this->gateway = new InMemoryBudgetGateway();
    }

    public function testAddBaseBudgetSuccessful(): void
    {
        $useCase = new AddBudget($this->gateway);

        $useCase(AddBudgetInput::create(
            baseSalary: '1000',
            userId: 1,
            paymentAt: 31
        ));

        $budget = $this->gateway->budgets[0];
        $this->assertCount(1, $this->gateway->budgets);
        $this->assertSame('1000', $budget->baseSalary());
    }

    public function testAddBudgetWithExpensesSuccessful(): void
    {
        $useCase = new AddBudget($this->gateway);

        $useCase(AddBudgetInput::create(
            baseSalary: '1000',
            userId: 1,
            paymentAt: 31,
            expenses: [
                AddExpenseInput::create(label: 'test', amount: '100', createdAt: '2023-01-01')
            ]
        ));

        $budget = $this->gateway->budgets[0];
        $this->assertCount(1, $this->gateway->budgets);
        $this->assertSame('1000', $budget->baseSalary());
        $this->assertTrue($budget->hasExpense());
    }
}
