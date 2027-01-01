<?php

declare(strict_types=1);

use App\Modules\Inventory\Application\Contracts\InventoryRepository;
use App\Modules\Inventory\Application\Enums\AddItemToInventoryError;
use App\Modules\Inventory\Application\Enums\InventoryRepositoryError;
use App\Modules\Inventory\Application\UseCases\AddItemToInventory;
use App\Modules\Inventory\Domain\Aggregates\Inventory;
use App\Modules\Inventory\Domain\Enums\InventoryError;
use App\Modules\Inventory\Domain\ValueObjects\InventoryId;
use App\Modules\Inventory\Domain\ValueObjects\ItemQuantity;
use App\Modules\Item\Application\Contracts\ItemDefinitionRepository;
use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\ItemStackingProfile;
use App\Modules\Item\Domain\ValueObjects\StackCompatibilityKey;
use App\Shared\Domain\Result;

it('adds items to an inventory and persists the changes', function () {
    $inventoryId = new InventoryId('inventory-123');
    $itemDefinitionId = new ItemDefinitionId('iron-ore');

    $inventory = new Inventory($inventoryId, 5);

    $stackingProfile = new ItemStackingProfile(
        $itemDefinitionId,
        10,
        new StackCompatibilityKey('standard'),
    );

    $inventoryRepository = Mockery::mock(InventoryRepository::class);

    $inventoryRepository->shouldReceive('findById')
        ->once()
        ->with($inventoryId)
        ->andReturn($inventory);

    $inventoryRepository->shouldReceive('save')
        ->once()
        ->with($inventory, 0)
        ->andReturn(Result::success(null));

    $itemDefinitionRepository = Mockery::mock(ItemDefinitionRepository::class);

    $itemDefinitionRepository->shouldReceive('findStackingProfile')
        ->once()
        ->with($itemDefinitionId)
        ->andReturn($stackingProfile);

    $useCase = new AddItemToInventory(
        $inventoryRepository,
        $itemDefinitionRepository,
    );

    $result = $useCase->execute(
        $inventoryId,
        $itemDefinitionId,
        new ItemQuantity(5),
    );

    expect($result->isSuccess())->toBeTrue()
        ->and($result->value())->toBe([0]);
});

it('returns an error when the inventory does not exist', function () {
    $inventoryId = new InventoryId('inventory-123');
    $itemDefinitionId = new ItemDefinitionId('iron-ore');

    $inventoryRepository = Mockery::mock(InventoryRepository::class);

    $inventoryRepository->shouldReceive('findById')
        ->once()
        ->with($inventoryId)
        ->andReturn(null);

    $inventoryRepository->shouldNotReceive('save');

    $itemDefinitionRepository = Mockery::mock(ItemDefinitionRepository::class);

    $itemDefinitionRepository->shouldNotReceive('findStackingProfile');

    $useCase = new AddItemToInventory(
        $inventoryRepository,
        $itemDefinitionRepository,
    );

    $result = $useCase->execute(
        $inventoryId,
        $itemDefinitionId,
        new ItemQuantity(5),
    );

    expect($result->isFailure())->toBeTrue()
        ->and($result->error())
        ->toBe(AddItemToInventoryError::InventoryNotFound);
});

it('returns an error when the item definition does not exist', function () {
    $inventoryId = new InventoryId('inventory-123');
    $itemDefinitionId = new ItemDefinitionId('iron-ore');

    $inventory = new Inventory($inventoryId, 5);

    $inventoryRepository = Mockery::mock(InventoryRepository::class);

    $inventoryRepository->shouldReceive('findById')
        ->once()
        ->with($inventoryId)
        ->andReturn($inventory);

    $inventoryRepository->shouldNotReceive('save');

    $itemDefinitionRepository = Mockery::mock(ItemDefinitionRepository::class);

    $itemDefinitionRepository->shouldReceive('findStackingProfile')
        ->once()
        ->with($itemDefinitionId)
        ->andReturn(null);

    $useCase = new AddItemToInventory(
        $inventoryRepository,
        $itemDefinitionRepository,
    );

    $result = $useCase->execute(
        $inventoryId,
        $itemDefinitionId,
        new ItemQuantity(5),
    );

    expect($result->isFailure())->toBeTrue()
        ->and($result->error())
        ->toBe(AddItemToInventoryError::ItemDefinitionNotFound);
});

it('returns a domain error when the item is not stackable', function () {
    $inventoryId = new InventoryId('inventory-123');
    $itemDefinitionId = new ItemDefinitionId('unique-sword');

    $inventory = new Inventory($inventoryId, 5);

    $stackingProfile = new ItemStackingProfile(
        $itemDefinitionId,
        1,
        new StackCompatibilityKey('unique'),
    );

    $inventoryRepository = Mockery::mock(InventoryRepository::class);

    $inventoryRepository->shouldReceive('findById')
        ->once()
        ->with($inventoryId)
        ->andReturn($inventory);

    $inventoryRepository->shouldNotReceive('save');

    $itemDefinitionRepository = Mockery::mock(ItemDefinitionRepository::class);

    $itemDefinitionRepository->shouldReceive('findStackingProfile')
        ->once()
        ->with($itemDefinitionId)
        ->andReturn($stackingProfile);

    $useCase = new AddItemToInventory(
        $inventoryRepository,
        $itemDefinitionRepository,
    );

    $result = $useCase->execute(
        $inventoryId,
        $itemDefinitionId,
        new ItemQuantity(1),
    );

    expect($result->isFailure())->toBeTrue()
        ->and($result->error())
        ->toBe(InventoryError::ItemNotStackable)
        ->and($inventory->version())->toBe(0);
});

it('returns a domain error when the inventory has insufficient capacity', function () {
    $inventoryId = new InventoryId('inventory-123');
    $itemDefinitionId = new ItemDefinitionId('iron-ore');

    $inventory = new Inventory($inventoryId, 1);

    $stackingProfile = new ItemStackingProfile(
        $itemDefinitionId,
        10,
        new StackCompatibilityKey('standard'),
    );

    $inventoryRepository = Mockery::mock(InventoryRepository::class);

    $inventoryRepository->shouldReceive('findById')
        ->once()
        ->with($inventoryId)
        ->andReturn($inventory);

    $inventoryRepository->shouldNotReceive('save');

    $itemDefinitionRepository = Mockery::mock(ItemDefinitionRepository::class);

    $itemDefinitionRepository->shouldReceive('findStackingProfile')
        ->once()
        ->with($itemDefinitionId)
        ->andReturn($stackingProfile);

    $useCase = new AddItemToInventory(
        $inventoryRepository,
        $itemDefinitionRepository,
    );

    $result = $useCase->execute(
        $inventoryId,
        $itemDefinitionId,
        new ItemQuantity(11),
    );

    expect($result->isFailure())->toBeTrue()
        ->and($result->error())
        ->toBe(InventoryError::InsufficientCapacity)
        ->and($inventory->version())->toBe(0)
        ->and($inventory->slots())->toHaveCount(1)
        ->and($inventory->slots()[0]->isEmpty())->toBeTrue();
});

it('returns an application error when persistence detects a concurrency conflict', function () {
    $inventoryId = new InventoryId('inventory-123');
    $itemDefinitionId = new ItemDefinitionId('iron-ore');

    $inventory = new Inventory($inventoryId, 5);

    $stackingProfile = new ItemStackingProfile(
        $itemDefinitionId,
        10,
        new StackCompatibilityKey('standard'),
    );

    $inventoryRepository = Mockery::mock(InventoryRepository::class);

    $inventoryRepository->shouldReceive('findById')
        ->once()
        ->with($inventoryId)
        ->andReturn($inventory);

    $inventoryRepository->shouldReceive('save')
        ->once()
        ->with($inventory, 0)
        ->andReturn(Result::failure(
            InventoryRepositoryError::ConcurrencyConflict,
        ));

    $itemDefinitionRepository = Mockery::mock(ItemDefinitionRepository::class);

    $itemDefinitionRepository->shouldReceive('findStackingProfile')
        ->once()
        ->with($itemDefinitionId)
        ->andReturn($stackingProfile);

    $useCase = new AddItemToInventory(
        $inventoryRepository,
        $itemDefinitionRepository,
    );

    $result = $useCase->execute(
        $inventoryId,
        $itemDefinitionId,
        new ItemQuantity(5),
    );

    expect($result->isFailure())->toBeTrue()
        ->and($result->error())
        ->toBe(AddItemToInventoryError::ConcurrencyConflict)
        ->and($inventory->version())->toBe(1);
});
