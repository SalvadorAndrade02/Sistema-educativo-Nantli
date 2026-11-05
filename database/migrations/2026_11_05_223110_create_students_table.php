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

        Schema::create('students', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('student_number', 40);

            $table->date('birth_date')->nullable();

            $table->string('phone', 25)->nullable();

            $table->enum('status', [
                'active',
                'inactive',
                'graduated',
            ])->default('active');

            $table->timestamps();

            $table->unique(
                ['institution_id', 'student_number'],
                'students_institution_number_unique'
            );

            $table->unique(
                ['institution_id', 'user_id'],
                'students_institution_user_unique'
            );

            $table->index(['institution_id', 'status']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
