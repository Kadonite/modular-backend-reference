<?php

declare(strict_types=1);

namespace App\Modules\Item\Infrastructure\Persistence\Mappers;

use App\Modules\Item\Domain\Aggregates\ItemDefinition;
use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\StackCompatibilityKey;
use App\Modules\Item\Infrastructure\Persistence\Eloquent\Models\ItemDefinitionRecord;

final class ItemDefinitionMapper
{
    public function toDomain(ItemDefinitionRecord $record): ItemDefinition
    {
        return new ItemDefinition(
            id: new ItemDefinitionId($record->getKey()),
            maxStackSize: $record->max_stack_size,
            compatibilityKey: new StackCompatibilityKey(
                $record->stack_compatibility_key,
            ),
        );
    }

    /**
     * @return array{
     *     id: string,
     *     max_stack_size: int,
     *     stack_compatibility_key: string
     * }
     */
    public function toRecordAttributes(
        ItemDefinition $definition,
    ): array {
        return [
            'id' => $definition->id()->value(),
            'max_stack_size' => $definition->maxStackSize(),
            'stack_compatibility_key' => $definition->compatibilityKey()->value(),
        ];
    }
}
