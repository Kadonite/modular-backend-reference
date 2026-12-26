<?php

use App\Modules\Inventory\Application\Contracts\InventoryIdGenerator;
use App\Modules\Inventory\Infrastructure\Persistence\Generators\UuidInventoryIdGenerator;

it('resolves the inventory ID generator from the service container', function () {
    $generator = app(InventoryIdGenerator::class);

    expect($generator)->toBeInstanceOf(UuidInventoryIdGenerator::class);
});
