<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Infrastructure\Persistence\Generators;

use App\Modules\Inventory\Application\Contracts\InventoryIdGenerator;
use App\Modules\Inventory\Domain\ValueObjects\InventoryId;
use Illuminate\Support\Str;

final class UuidInventoryIdGenerator implements InventoryIdGenerator
{
    public function generate(): InventoryId
    {
        return new InventoryId((string) Str::uuid());
    }
}
