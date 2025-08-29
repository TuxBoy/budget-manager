<?php
declare(strict_types=1);

namespace App\Domain\Budget\Gateway;

use App\Domain\Budget\Model\Budget;

interface BudgetGatewayInterface
{
    public function save(Budget $budget): void;
}
