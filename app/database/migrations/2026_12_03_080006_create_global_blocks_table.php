<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('color_hex', 20)->default('#FFFF00');
            $table->timestamps();

            $table->unique(['period_id', 'day_of_week', 'start_time'], 'gb_period_day_start_unique');
            $table->index(['period_id', 'day_of_week'], 'gb_period_day_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_blocks');
    }
};
