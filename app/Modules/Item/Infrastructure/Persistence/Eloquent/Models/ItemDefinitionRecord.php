<?php

declare(strict_types=1);

namespace App\Modules\Item\Infrastructure\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

final class ItemDefinitionRecord extends Model
{
    protected $table = 'item_definitions';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'max_stack_size',
        'stack_compatibility_key',
    ];

    protected function casts(): array
    {
        return [
            'max_stack_size' => 'integer',
        ];
    }
}
