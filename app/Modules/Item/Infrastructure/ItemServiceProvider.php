<?php

declare(strict_types=1);

namespace App\Modules\Item\Infrastructure;

use App\Modules\Item\Application\Contracts\ItemDefinitionRepository;
use App\Modules\Item\Infrastructure\Persistence\Repositories\EloquentItemDefinitionRepository;
use Illuminate\Support\ServiceProvider;

final class ItemServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ItemDefinitionRepository::class,
            EloquentItemDefinitionRepository::class,
        );
    }
}
