<?php

declare(strict_types=1);

namespace App\Modules\Item\Application\Contracts;

use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\ItemStackingProfile;

interface ItemDefinitionRepository
{
    public function findStackingProfile(
        ItemDefinitionId $itemDefinitionId,
    ): ?ItemStackingProfile;
}
