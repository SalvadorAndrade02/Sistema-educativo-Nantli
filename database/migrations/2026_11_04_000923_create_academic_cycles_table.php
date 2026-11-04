<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('academic_cycles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('academic_template_id')
                ->constrained('academic_templates')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->string('code', 80);

            $table->string('education_level', 50);

            $table->date('starts_at');
            $table->date('ends_at');

            $table->string('status', 30)->default('draft');

            $table->unsignedInteger('template_version');

            $table->json('configuration');

            $table->timestamp('activated_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['institution_id', 'code'],
                'academic_cycles_institution_code_unique'
            );

            $table->index([
                'institution_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_cycles');
    }
};
