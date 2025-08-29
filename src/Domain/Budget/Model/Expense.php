<?php
declare(strict_types=1);

namespace App\Domain\Budget\Model;

final class Expense
{
    public function __construct(
        private readonly ?int $id,
        private readonly string $label,
        private readonly string $amount,
        private readonly Budget $budget,
        private readonly ?\DateTimeImmutable $createdAt = null,
    ) {}

    public function id(): ?int
    {
        return $this->id;
    }

    public function label(): string
    {
        return $this->label;
    }

    public function amount(): string
    {
        return $this->amount;
    }

    public function budget(): Budget
    {
        return $this->budget;
    }

    public function createdAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }
}
