<?php
declare(strict_types=1);

namespace App\Tests\Budget\InMemory;

use App\Domain\Budget\Gateway\BudgetGatewayInterface;
use App\Domain\Budget\Model\Budget;

final class InMemoryBudgetGateway implements BudgetGatewayInterface
{
    /**
     * @var Budget[]
     */
    public array $budgets = [];

    public function save(Budget $budget): void
    {
        $this->budgets[] = $budget;
    }
}
