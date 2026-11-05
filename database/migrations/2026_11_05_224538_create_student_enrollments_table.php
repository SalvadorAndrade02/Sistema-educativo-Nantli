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

        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('academic_cycle_id')
                ->constrained('academic_cycles')
                ->restrictOnDelete();

            $table->foreignId('school_group_id')
                ->constrained('school_groups')
                ->restrictOnDelete();

            $table->string('status', 20)->default('active');

            $table->timestamp('enrolled_at');
            $table->foreignId('enrolled_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['student_id', 'academic_cycle_id'],
                'enrollments_student_cycle_unique'
            );

            $table->index(['school_group_id', 'status']);
            $table->index(['academic_cycle_id', 'status']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};
