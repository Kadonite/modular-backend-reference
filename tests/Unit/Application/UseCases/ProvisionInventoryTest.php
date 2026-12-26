<?php

use App\Modules\Inventory\Application\Contracts\InventoryIdGenerator;
use App\Modules\Inventory\Application\Contracts\InventoryRepository;
use App\Modules\Inventory\Application\Enums\InventoryRepositoryError;
use App\Modules\Inventory\Application\UseCases\ProvisionInventory;
use App\Modules\Inventory\Domain\Aggregates\Inventory;
use App\Modules\Inventory\Domain\ValueObjects\InventoryId;
use App\Shared\Domain\Result;

it('provisions an inventory and returns its generated ID', function () {
    $inventoryId = new InventoryId('inventory-123');

    $idGenerator = Mockery::mock(InventoryIdGenerator::class);
    $idGenerator->shouldReceive('generate')
        ->once()
        ->andReturn($inventoryId);

    $repository = Mockery::mock(InventoryRepository::class);
    $repository->shouldReceive('create')
        ->once()
        ->with(Mockery::on(
            fn (Inventory $inventory): bool => $inventory->id()->value() === 'inventory-123'
                && $inventory->capacity() === 10,
        ))
        ->andReturn(Result::success(null));

    $useCase = new ProvisionInventory($idGenerator, $repository);

    $result = $useCase->execute(10);

    expect($result->isSuccess())->toBeTrue()
        ->and($result->value())->toBe($inventoryId);
});

it('propagates a repository failure when inventory creation fails', function () {
    $inventoryId = new InventoryId('inventory-123');

    $idGenerator = Mockery::mock(InventoryIdGenerator::class);
    $idGenerator->shouldReceive('generate')
        ->once()
        ->andReturn($inventoryId);

    $repository = Mockery::mock(InventoryRepository::class);
    $repository->shouldReceive('create')
        ->once()
        ->with(Mockery::type(Inventory::class))
        ->andReturn(Result::failure(
            InventoryRepositoryError::AlreadyExists,
        ));

    $useCase = new ProvisionInventory($idGenerator, $repository);

    $result = $useCase->execute(10);

    expect($result->isFailure())->toBeTrue()
        ->and($result->error())
        ->toBe(InventoryRepositoryError::AlreadyExists);
});
