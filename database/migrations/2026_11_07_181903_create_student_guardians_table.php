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

        Schema::create('student_guardians', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('guardian_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->enum('relationship', [
                'mother',
                'father',
                'guardian',
                'other',
            ])->default('guardian');

            $table->enum('status', [
                'pending',
                'active',
                'revoked',
            ])->default('pending');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['institution_id', 'guardian_user_id', 'student_id'],
                'student_guardians_unique'
            );

            $table->index(
                ['institution_id', 'guardian_user_id', 'status'],
                'student_guardians_access_idx'
            );
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_guardians');
    }
};
