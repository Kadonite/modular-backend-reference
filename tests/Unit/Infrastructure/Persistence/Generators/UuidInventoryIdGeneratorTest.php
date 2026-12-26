<?php

use App\Modules\Inventory\Domain\ValueObjects\InventoryId;
use App\Modules\Inventory\Infrastructure\Persistence\Generators\UuidInventoryIdGenerator;

it('generates a valid inventory ID', function () {
    $generator = new UuidInventoryIdGenerator;

    $inventoryId = $generator->generate();

    expect($inventoryId)->toBeInstanceOf(InventoryId::class)
        ->and($inventoryId->value())->toMatch(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
        );
});

it('generates unique inventory IDs', function () {
    $generator = new UuidInventoryIdGenerator;

    $first = $generator->generate();
    $second = $generator->generate();

    expect($first->value())->not->toBe($second->value());
});
