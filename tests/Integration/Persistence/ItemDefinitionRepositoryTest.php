<?php

declare(strict_types=1);

use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Infrastructure\Persistence\Mappers\ItemDefinitionMapper;
use App\Modules\Item\Infrastructure\Persistence\Repositories\EloquentItemDefinitionRepository;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->repository = new EloquentItemDefinitionRepository(
        new ItemDefinitionMapper,
    );
});

it('retrieves a stacking profile for an existing item definition', function (): void {
    DB::table('item_definitions')->insert([
        'id' => 'iron_ore',
        'max_stack_size' => 100,
        'stack_compatibility_key' => 'standard_ore',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $profile = $this->repository->findStackingProfile(
        new ItemDefinitionId('iron_ore'),
    );

    expect($profile)->not->toBeNull()
        ->and($profile->itemDefinitionId()->value())->toBe('iron_ore')
        ->and($profile->maxStackSize())->toBe(100)
        ->and($profile->compatibilityKey()->value())->toBe('standard_ore')
        ->and($profile->isStackable())->toBeTrue();
});

it('returns null when the item definition does not exist', function (): void {
    $profile = $this->repository->findStackingProfile(
        new ItemDefinitionId('unknown_item'),
    );

    expect($profile)->toBeNull();
});

it('retrieves a non-stackable item definition', function (): void {
    DB::table('item_definitions')->insert([
        'id' => 'unique_sword',
        'max_stack_size' => 1,
        'stack_compatibility_key' => 'unique_sword',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $profile = $this->repository->findStackingProfile(
        new ItemDefinitionId('unique_sword'),
    );

    expect($profile)->not->toBeNull()
        ->and($profile->maxStackSize())->toBe(1)
        ->and($profile->isStackable())->toBeFalse();
});

it('enforces a positive maximum stack size at database level', function (): void {
    expect(fn () => DB::table('item_definitions')->insert([
        'id' => 'invalid_item',
        'max_stack_size' => 0,
        'stack_compatibility_key' => 'invalid_item',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});
