<?php
declare(strict_types=1);

namespace App\Infrastructure\Budget\Gateway;

use App\Domain\Budget\Gateway\BudgetGatewayInterface;
use App\Domain\Budget\Model\Budget;
use App\Service\Connection\ConnectionInterface;

final class BudgetGateway implements BudgetGatewayInterface
{
    public function __construct(private ConnectionInterface $pdoConnection)
    {
    }

    public function save(Budget $budget): void
    {

    }
}
