<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_groups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_cycle_id')
                ->constrained('academic_cycles')
                ->restrictOnDelete();

            $table->foreignId('study_program_id')
                ->constrained('study_programs')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('semester');

            $table->string('code', 20);
            $table->string('shift', 20);

            $table->string('status', 20)
                ->default('active');

            $table->timestamps();

            $table->unique(
                [
                    'academic_cycle_id',
                    'study_program_id',
                    'semester',
                    'code',
                ],
                'school_groups_cycle_program_semester_code_unique'
            );

            $table->index([
                'study_program_id',
                'academic_cycle_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_groups');
    }
};
