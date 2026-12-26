<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Application\Contracts;

use App\Modules\Inventory\Domain\ValueObjects\InventoryId;

interface InventoryIdGenerator
{
    public function generate(): InventoryId;
}
