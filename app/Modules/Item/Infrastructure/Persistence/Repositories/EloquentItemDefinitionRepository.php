<?php

declare(strict_types=1);

namespace App\Modules\Item\Infrastructure\Persistence\Repositories;

use App\Modules\Item\Application\Contracts\ItemDefinitionRepository;
use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\ItemStackingProfile;
use App\Modules\Item\Infrastructure\Persistence\Eloquent\Models\ItemDefinitionRecord;
use App\Modules\Item\Infrastructure\Persistence\Mappers\ItemDefinitionMapper;

final readonly class EloquentItemDefinitionRepository implements ItemDefinitionRepository
{
    public function __construct(
        private ItemDefinitionMapper $mapper,
    ) {}

    public function findStackingProfile(
        ItemDefinitionId $itemDefinitionId,
    ): ?ItemStackingProfile {
        $record = ItemDefinitionRecord::query()->find(
            $itemDefinitionId->value(),
        );

        if ($record === null) {
            return null;
        }

        return $this->mapper
            ->toDomain($record)
            ->stackingProfile();
    }
}
