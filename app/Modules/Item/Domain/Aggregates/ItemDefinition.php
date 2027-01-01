<?php

declare(strict_types=1);

namespace App\Modules\Item\Domain\Aggregates;

use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\ItemStackingProfile;
use App\Modules\Item\Domain\ValueObjects\StackCompatibilityKey;

final readonly class ItemDefinition
{
    public function __construct(
        private ItemDefinitionId $id,
        private int $maxStackSize,
        private StackCompatibilityKey $compatibilityKey,
    ) {
        // ItemStackingProfile enforces the stack-size invariant.
        new ItemStackingProfile(
            $this->id,
            $this->maxStackSize,
            $this->compatibilityKey,
        );
    }

    public function id(): ItemDefinitionId
    {
        return $this->id;
    }

    public function maxStackSize(): int
    {
        return $this->maxStackSize;
    }

    public function compatibilityKey(): StackCompatibilityKey
    {
        return $this->compatibilityKey;
    }

    public function stackingProfile(): ItemStackingProfile
    {
        return new ItemStackingProfile(
            $this->id,
            $this->maxStackSize,
            $this->compatibilityKey,
        );
    }
}
