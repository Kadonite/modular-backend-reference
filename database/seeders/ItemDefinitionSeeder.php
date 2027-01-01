<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Modules\Item\Infrastructure\Persistence\Eloquent\Models\ItemDefinitionRecord;
use Illuminate\Database\Seeder;

class ItemDefinitionSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            [
                'id' => 'iron_ore',
                'max_stack_size' => 100,
                'stack_compatibility_key' => 'standard_ore',
            ],
            [
                'id' => 'health_potion',
                'max_stack_size' => 20,
                'stack_compatibility_key' => 'health_potion',
            ],
            [
                'id' => 'iron_sword',
                'max_stack_size' => 1,
                'stack_compatibility_key' => 'iron_sword',
            ],
        ];

        foreach ($definitions as $definition) {
            ItemDefinitionRecord::query()->firstOrCreate(
                ['id' => $definition['id']],
                $definition,
            );
        }
    }
}
