<?php
declare(strict_types=1);

namespace App\Domain\Budget\Input;

final class AddExpenseInput
{
    public ?string $label = null;
    public ?string $amount = null;

    public ?string $createdAt = null;

    public static function create(
        string $label,
        string $amount,
        string $createdAt,
    ): self {
        $input = new self();
        $input->label = $label;
        $input->amount = $amount;
        $input->createdAt = $createdAt;
        return $input;
    }
}
