<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('grade_publications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('grading_period_id')
                ->constrained('grading_periods')
                ->restrictOnDelete();

            $table->foreignId('published_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('published_at');

            $table->timestamps();

            $table->unique(
                ['grading_period_id'],
                'grade_publications_period_unique'
            );

            $table->index([
                'institution_id',
                'published_at',
            ]);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_publications');
    }
};
