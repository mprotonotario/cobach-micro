<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('period_subject_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->cascadeOnDelete();
            $table->unsignedTinyInteger('grade');
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->unsignedTinyInteger('weekly_hours');
            $table->timestamps();

            $table->unique(['period_id', 'grade', 'subject_id'], 'psa_period_grade_subject_unique');
            $table->index(['period_id', 'grade'], 'psa_period_grade_idx');
            $table->index(['period_id', 'teacher_id'], 'psa_period_teacher_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('period_subject_assignments');
    }
};
