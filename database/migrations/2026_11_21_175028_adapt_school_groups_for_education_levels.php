<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('school_groups', function (Blueprint $table) {
            // Educación básica no requiere una carrera.
            $table->unsignedBigInteger('study_program_id')
                ->nullable()
                ->change();

            // Conservamos semestre para universidad y preparatoria.
            $table->unsignedTinyInteger('semester')
                ->nullable()
                ->change();

            // Nuevo campo para preescolar, primaria y secundaria.
            $table->unsignedTinyInteger('grade')
                ->nullable()
                ->after('semester');
        });

        // Garantizar una clave de grupo por grado y ciclo.
        // Los registros universitarios mantienen grade = NULL.
        Schema::table('school_groups', function (Blueprint $table) {
            $table->unique(
                ['academic_cycle_id', 'grade', 'code'],
                'school_groups_cycle_grade_code_unique'
            );
        });
    }

    public function down(): void
    {
        // Evitar una reversión destructiva si ya existen
        // grupos que utilizan el nuevo esquema.
        if (
            DB::table('school_groups')
                ->whereNull('study_program_id')
                ->orWhereNull('semester')
                ->orWhereNotNull('grade')
                ->exists()
        ) {
            throw new RuntimeException(
                'No se puede revertir: existen grupos que ' .
                'utilizan la estructura multinivel.'
            );
        }

        Schema::table('school_groups', function (Blueprint $table) {
            $table->dropUnique(
                'school_groups_cycle_grade_code_unique'
            );

            $table->dropColumn('grade');

            $table->unsignedBigInteger('study_program_id')
                ->nullable(false)
                ->change();

            $table->unsignedTinyInteger('semester')
                ->nullable(false)
                ->change();
        });
    }
};
