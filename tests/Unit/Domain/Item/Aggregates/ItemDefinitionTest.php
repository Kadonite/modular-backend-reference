<?php

declare(strict_types=1);

use App\Modules\Item\Domain\Aggregates\ItemDefinition;
use App\Modules\Item\Domain\ValueObjects\ItemDefinitionId;
use App\Modules\Item\Domain\ValueObjects\ItemStackingProfile;
use App\Modules\Item\Domain\ValueObjects\StackCompatibilityKey;
use InvalidArgumentException;

it('creates a valid item definition', function (): void {
    $id = new ItemDefinitionId('iron_sword');
    $compatibilityKey = new StackCompatibilityKey('iron_sword');

    $definition = new ItemDefinition(
        $id,
        1,
        $compatibilityKey,
    );

    expect($definition->id()->equals($id))->toBeTrue()
        ->and($definition->maxStackSize())->toBe(1)
        ->and($definition->compatibilityKey()->equals($compatibilityKey))
        ->toBeTrue();
});

it('creates an equivalent stacking profile', function (): void {
    $id = new ItemDefinitionId('health_potion');
    $compatibilityKey = new StackCompatibilityKey('health_potion');

    $definition = new ItemDefinition(
        $id,
        20,
        $compatibilityKey,
    );

    $profile = $definition->stackingProfile();

    expect($profile)->toEqual(
        new ItemStackingProfile(
            $id,
            20,
            $compatibilityKey,
        ),
    );
});

it('identifies stackable definitions', function (): void {
    $definition = new ItemDefinition(
        new ItemDefinitionId('health_potion'),
        20,
        new StackCompatibilityKey('health_potion'),
    );

    expect($definition->stackingProfile()->isStackable())->toBeTrue();
});

it('identifies non-stackable definitions', function (): void {
    $definition = new ItemDefinition(
        new ItemDefinitionId('iron_sword'),
        1,
        new StackCompatibilityKey('iron_sword'),
    );

    expect($definition->stackingProfile()->isStackable())->toBeFalse();
});

it('rejects an invalid maximum stack size', function (): void {
    new ItemDefinition(
        new ItemDefinitionId('invalid_item'),
        0,
        new StackCompatibilityKey('invalid_item'),
    );
})->throws(InvalidArgumentException::class);
