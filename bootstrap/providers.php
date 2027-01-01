<?php

use App\Modules\Inventory\Infrastructure\InventoryServiceProvider;
use App\Modules\Item\Infrastructure\ItemServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    InventoryServiceProvider::class,
    ItemServiceProvider::class,
];
