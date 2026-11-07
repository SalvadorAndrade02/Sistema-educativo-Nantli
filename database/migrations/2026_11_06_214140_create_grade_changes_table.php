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

        Schema::create('grade_changes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_grade_id')
                ->constrained('student_grades')
                ->restrictOnDelete();

            $table->decimal('previous_grade', 6, 2)->nullable();
            $table->decimal('new_grade', 6, 2);

            $table->foreignId('changed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('changed_at');

            $table->index(['student_grade_id', 'changed_at']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_changes');
    }
};
