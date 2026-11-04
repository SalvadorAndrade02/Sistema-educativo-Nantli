<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->string('name', 180);
            $table->string('code', 50);

            $table->string('education_level', 50)
                ->default('university');

            $table->unsignedTinyInteger('total_semesters');

            $table->text('description')->nullable();

            $table->string('status', 30)
                ->default('active');

            $table->timestamps();

            $table->unique(
                ['institution_id', 'code'],
                'study_program_institution_code_unique'
            );

            $table->index([
                'institution_id',
                'education_level',
                'status',
            ], 'study_program_institution_level_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
