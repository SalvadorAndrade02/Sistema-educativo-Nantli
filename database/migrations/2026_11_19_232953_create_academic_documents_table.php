<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('academic_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('institution_id')
                ->constrained('institutions')
                ->restrictOnDelete();

            $table->foreignId('academic_document_request_id')
                ->unique('academic_documents_request_unique')
                ->constrained('academic_document_requests')
                ->restrictOnDelete();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->string('type', 30);

            $table->string('folio', 60)->unique();

            // Archivo en almacenamiento privado.
            $table->string('storage_disk', 40)
                ->default('local');

            $table->string('file_path', 500);

            // Copia de los datos académicos autorizados.
            $table->json('snapshot');

            // SHA-256 del PDF generado.
            $table->char('file_hash', 64);

            $table->foreignId('issued_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('issued_at');

            $table->foreignId('revoked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('revoked_at')->nullable();

            $table->text('revocation_reason')->nullable();

            $table->timestamps();

            $table->index(
                ['institution_id', 'student_id', 'type'],
                'academic_documents_student_idx'
            );

            $table->index(
                ['institution_id', 'issued_at'],
                'academic_documents_issued_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_documents');
    }
};