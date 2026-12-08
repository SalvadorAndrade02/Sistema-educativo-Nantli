<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('academic_document_requests', function (Blueprint $table) {
            $table->foreignId('student_enrollment_id')
                ->nullable()
                ->after('academic_cycle_id')
                ->constrained('student_enrollments')
                ->restrictOnDelete();

            $table->index(
                ['institution_id', 'student_enrollment_id', 'status'],
                'document_requests_enrollment_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('academic_document_requests', function (Blueprint $table) {
            $table->dropIndex('document_requests_enrollment_status_idx');
            $table->dropConstrainedForeignId('student_enrollment_id');
        });
    }
};