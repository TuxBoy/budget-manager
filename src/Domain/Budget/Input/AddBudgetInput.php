<?php
declare(strict_types=1);

namespace App\Domain\Budget\Input;

final class AddBudgetInput
{
    public ?string $baseSalary = null;

    public ?int $userId = null;

    public ?int $paymentAt = null;

    /**
     * @var AddExpenseInput[]
     */
    public array $expenses = [];

    public static function create(
        string $baseSalary,
        int $userId,
        int $paymentAt,
        array $expenses = []
    ): self {
        $input = new self();
        $input->baseSalary = $baseSalary;
        $input->expenses = $expenses;
        $input->userId = $userId;
        $input->paymentAt = $paymentAt;

        return $input;
    }
}
