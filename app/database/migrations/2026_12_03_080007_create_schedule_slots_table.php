<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->string('time_block', 20);
            $table->foreignId('period_subject_assignment_id')->nullable()->constrained('period_subject_assignments')->nullOnDelete();
            $table->foreignId('global_block_id')->nullable()->constrained('global_blocks')->nullOnDelete();
            $table->timestamps();

            $table->unique(['period_id', 'group_id', 'day_of_week', 'time_block'], 'ss_period_group_day_block_unique');
            $table->index(['period_id', 'day_of_week', 'time_block'], 'ss_period_day_block_idx');
            $table->index(['period_subject_assignment_id'], 'ss_assignment_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_slots');
    }
};
