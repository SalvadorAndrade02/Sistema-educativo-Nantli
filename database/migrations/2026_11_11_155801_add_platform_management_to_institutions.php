<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('cct', 10)
                ->unique();

            $table->string('education_level', 30);

            $table->string('logo_path', 500)
                ->nullable();
        });

        Schema::table('institution_memberships', function (Blueprint $table) {
            $table->string('username', 60)
                ->nullable();

            $table->unique(
                ['institution_id', 'username'],
                'institution_memberships_username_unique'
            );
        });

        Schema::create('platform_admins', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_admins');

        Schema::table('institution_memberships', function (Blueprint $table) {
            $table->dropUnique(
                'institution_memberships_username_unique'
            );

            $table->dropColumn('username');
        });

        Schema::table('institutions', function (Blueprint $table) {
            $table->dropUnique(['cct']);

            $table->dropColumn([
                'cct',
                'education_level',
                'logo_path',
            ]);
        });
    }
};
