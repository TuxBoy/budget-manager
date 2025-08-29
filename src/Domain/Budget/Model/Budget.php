<?php
declare(strict_types=1);

namespace App\Domain\Budget\Model;

final class Budget
{
    public function __construct(
        private readonly ?int $id,
        private readonly int $userId,
        private readonly string $baseSalary,
        private readonly string $salaryActual,
        /** @var Expense[] $expenses */
        private array $expenses = [],
        private ?\DateTimeImmutable $paymentAt = null,
    ) {
    }

    public function baseSalary(): string
    {
        return $this->baseSalary;
    }

    public function id(): int
    {
        return $this->id;
    }

    public function getPaymentAt(): ?\DateTimeImmutable
    {
        return $this->paymentAt;
    }

    public function getExpenses(): array
    {
        return $this->expenses;
    }

    public function addExpense(Expense $expense): void
    {
        $this->expenses[] = $expense;
    }

    public function hasExpense(): bool
    {
        return \count($this->expenses) > 0;
    }
}
