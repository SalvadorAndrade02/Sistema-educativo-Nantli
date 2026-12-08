<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('grade_changes', function (Blueprint $table) {
            $table->string('change_type', 30)
                ->default('teacher_capture');

            $table->text('reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('grade_changes', function (Blueprint $table) {
            $table->dropColumn([
                'change_type',
                'reason',
            ]);
        });
    }
};