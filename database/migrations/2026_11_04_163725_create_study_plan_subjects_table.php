<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_plan_subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('study_plan_id')
                ->constrained('study_plans')
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('semester');

            $table->unsignedSmallInteger('position')->default(1);

            $table->timestamps();

            $table->unique(
                ['study_plan_id', 'subject_id'],
                'study_plan_subject_unique'
            );

            $table->index([
                'study_plan_id',
                'semester',
                'position',
            ], 'study_plan_subjects_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_plan_subjects');
    }
};
