<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Application\UseCases;

use App\Modules\Inventory\Application\Contracts\InventoryIdGenerator;
use App\Modules\Inventory\Application\Contracts\InventoryRepository;
use App\Modules\Inventory\Application\Enums\InventoryRepositoryError;
use App\Modules\Inventory\Domain\Aggregates\Inventory;
use App\Modules\Inventory\Domain\ValueObjects\InventoryId;
use App\Shared\Domain\Result;

final readonly class ProvisionInventory
{
    public function __construct(
        private InventoryIdGenerator $idGenerator,
        private InventoryRepository $repository,
    ) {}

    /**
     * @return Result<InventoryId, InventoryRepositoryError>
     */
    public function execute(int $capacity): Result
    {
        $inventoryId = $this->idGenerator->generate();

        $inventory = new Inventory(
            $inventoryId,
            $capacity,
        );

        $result = $this->repository->create($inventory);

        if ($result->isFailure()) {
            return Result::failure($result->error());
        }

        return Result::success($inventoryId);
    }
}
