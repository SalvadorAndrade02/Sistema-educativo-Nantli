<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('grading_periods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_cycle_id')
                ->constrained('academic_cycles')
                ->restrictOnDelete();

            $table->string('name', 100);
            $table->unsignedTinyInteger('position');

            $table->date('starts_at');
            $table->date('ends_at');

            $table->date('capture_starts_at');
            $table->date('capture_ends_at');

            $table->string('status', 30)->default('draft');

            $table->timestamps();

            $table->unique([
                'academic_cycle_id',
                'position',
            ], 'grading_period_cycle_position_unique');

            $table->index([
                'academic_cycle_id',
                'starts_at',
                'ends_at',
            ], 'grading_period_cycle_dates_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_periods');
    }
};
