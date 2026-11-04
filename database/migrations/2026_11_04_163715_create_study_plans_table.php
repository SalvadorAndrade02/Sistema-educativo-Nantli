<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('study_program_id')
                ->constrained('study_programs')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('code', 50);

            $table->unsignedInteger('version')->default(1);

            $table->string('status', 20)->default('draft');

            $table->text('description')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['study_program_id', 'code'],
                'study_plans_program_code_unique'
            );

            $table->unique(
                ['study_program_id', 'version'],
                'study_plans_program_version_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_plans');
    }
};
