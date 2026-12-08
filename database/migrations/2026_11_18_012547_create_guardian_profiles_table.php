<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guardian_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('full_name', 150);
            $table->string('phone', 25)->nullable();
            $table->string('alternate_phone', 25)->nullable();

            $table->timestamps();

            $table->unique(
                ['institution_id', 'user_id'],
                'guardian_profiles_institution_user_unique'
            );

            $table->index(
                ['institution_id', 'full_name'],
                'guardian_profiles_name_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_profiles');
    }
};
