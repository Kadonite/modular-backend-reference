<?php

declare(strict_types=1);

use App\Modules\Item\Domain\Aggregates\ItemDefinition;
use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\StackCompatibilityKey;
use App\Modules\Item\Infrastructure\Persistence\Eloquent\Models\ItemDefinitionRecord;
use App\Modules\Item\Infrastructure\Persistence\Mappers\ItemDefinitionMapper;

beforeEach(function (): void {
    $this->mapper = new ItemDefinitionMapper;
});

it('maps an eloquent record to an item definition', function (): void {
    $record = new ItemDefinitionRecord([
        'id' => 'health_potion',
        'max_stack_size' => 20,
        'stack_compatibility_key' => 'health_potion',
    ]);

    $definition = $this->mapper->toDomain($record);

    expect($definition->id()->value())->toBe('health_potion')
        ->and($definition->maxStackSize())->toBe(20)
        ->and($definition->compatibilityKey()->value())
        ->toBe('health_potion');
});

it('maps an item definition to record attributes', function (): void {
    $definition = new ItemDefinition(
        new ItemDefinitionId('health_potion'),
        20,
        new StackCompatibilityKey('health_potion'),
    );

    expect($this->mapper->toRecordAttributes($definition))
        ->toBe([
            'id' => 'health_potion',
            'max_stack_size' => 20,
            'stack_compatibility_key' => 'health_potion',
        ]);
});
