<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Application\Enums;

enum AddItemToInventoryError: string
{
    case InventoryNotFound = 'inventory_not_found';

    case ItemDefinitionNotFound = 'item_definition_not_found';

    case ConcurrencyConflict = 'concurrency_conflict';
}
