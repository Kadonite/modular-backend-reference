<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_definitions', function (Blueprint $table): void {
            $table->text('id')->primary();
            $table->integer('max_stack_size');
            $table->text('stack_compatibility_key');
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement(
                'ALTER TABLE item_definitions
            ADD CONSTRAINT item_definitions_max_stack_size_check
            CHECK (max_stack_size > 0)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('item_definitions');
    }
};
