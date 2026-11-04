<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->string('code', 50);
            $table->string('name', 180);

            $table->string('education_level', 50)
                ->default('university');

            $table->text('description')->nullable();

            $table->string('status', 20)
                ->default('active');

            $table->timestamps();

            $table->unique(
                ['institution_id', 'code'],
                'subjects_institution_code_unique'
            );

            $table->index([
                'institution_id',
                'education_level',
                'status',
            ], 'subjects_institution_level_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
