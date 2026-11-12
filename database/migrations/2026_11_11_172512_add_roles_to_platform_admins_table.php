<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('platform_admins', function (Blueprint $table) {
            $table->string('role', 20)
                ->default('operator');

            $table->string('status', 20)
                ->default('active');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('platform_admins', function (Blueprint $table) {
            $table->dropForeign(['created_by']);

            $table->dropColumn([
                'role',
                'status',
                'created_by',
            ]);
        });
    }
};
