<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Application\UseCases;

use App\Modules\Inventory\Application\Contracts\InventoryRepository;
use App\Modules\Inventory\Application\Enums\AddItemToInventoryError;
use App\Modules\Inventory\Application\Enums\InventoryRepositoryError;
use App\Modules\Inventory\Domain\Enums\InventoryError;
use App\Modules\Inventory\Domain\ValueObjects\InventoryId;
use App\Modules\Inventory\Domain\ValueObjects\ItemQuantity;
use App\Modules\Item\Application\Contracts\ItemDefinitionRepository;
use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Shared\Domain\Result;
use LogicException;

final readonly class AddItemToInventory
{
    public function __construct(
        private InventoryRepository $inventoryRepository,
        private ItemDefinitionRepository $itemDefinitionRepository,
    ) {}

    /**
     * @return Result<list<int>, InventoryError|AddItemToInventoryError>
     */
    public function execute(
        InventoryId $inventoryId,
        ItemDefinitionId $itemDefinitionId,
        ItemQuantity $quantity,
    ): Result {
        $inventory = $this->inventoryRepository->findById($inventoryId);

        if ($inventory === null) {
            return Result::failure(
                AddItemToInventoryError::InventoryNotFound,
            );
        }

        $stackingProfile = $this->itemDefinitionRepository
            ->findStackingProfile($itemDefinitionId);

        if ($stackingProfile === null) {
            return Result::failure(
                AddItemToInventoryError::ItemDefinitionNotFound,
            );
        }

        $expectedVersion = $inventory->version();

        $addResult = $inventory->addItem($quantity, $stackingProfile);

        if ($addResult->isFailure()) {
            return Result::failure($addResult->error());
        }

        $saveResult = $this->inventoryRepository->save(
            $inventory,
            $expectedVersion,
        );

        if ($saveResult->isFailure()) {
            if ($saveResult->error() !== InventoryRepositoryError::ConcurrencyConflict) {
                throw new LogicException(
                    'Unexpected inventory repository failure.',
                );
            }

            return Result::failure(
                AddItemToInventoryError::ConcurrencyConflict,
            );
        }

        return Result::success($addResult->value());
    }
}
