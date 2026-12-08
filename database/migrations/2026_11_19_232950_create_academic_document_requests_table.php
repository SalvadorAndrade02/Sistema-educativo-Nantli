<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('academic_document_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('academic_cycle_id')
                ->nullable()
                ->constrained('academic_cycles')
                ->restrictOnDelete();

            // report_card = Boleta
            // transcript = Kardex
            $table->string('type', 30);

            // pending, rejected, issued
            $table->string('status', 20)
                ->default('pending');

            $table->text('request_notes')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();

            $table->index(
                ['institution_id', 'status', 'created_at'],
                'document_requests_institution_status_idx'
            );

            $table->index(
                ['institution_id', 'student_id', 'type'],
                'document_requests_student_type_idx'
            );

            $table->index(
                ['requested_by', 'created_at'],
                'document_requests_requester_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_document_requests');
    }
};