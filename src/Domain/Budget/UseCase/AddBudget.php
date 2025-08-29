<?php
declare(strict_types=1);

namespace App\Domain\Budget\UseCase;

use App\Domain\Budget\Gateway\BudgetGatewayInterface;
use App\Domain\Budget\Input\AddBudgetInput;
use App\Domain\Budget\Model\Budget;
use App\Domain\Budget\Model\Expense;

final readonly class AddBudget
{
    public function __construct(private BudgetGatewayInterface $budgetGateway)
    {
    }

    public function __invoke(AddBudgetInput $input): void
    {
        $budget = new Budget(
            id: null,
            userId: $input->userId,
            baseSalary: $input->baseSalary,
            salaryActual: $input->baseSalary,
            paymentAt: new \DateTimeImmutable(sprintf('%s-%s-%02d', date('Y'), date('m'), $input->paymentAt)),
        );

        foreach ($input->expenses as $expense) {
            $expense = new Expense(
                id: null,
                label: $expense->label,
                amount: $expense->amount,
                budget: $budget,
                createdAt: new \DateTimeImmutable($expense->createdAt),
            );
            $budget->addExpense($expense);
        }

        $this->budgetGateway->save($budget);
    }
}
