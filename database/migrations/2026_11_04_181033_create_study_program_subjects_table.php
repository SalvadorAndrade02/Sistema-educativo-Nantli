<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('study_program_subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('study_program_id')
                ->constrained('study_programs')
                ->restrictOnDelete();

            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['study_program_id', 'subject_id'],
                'study_program_subject_unique'
            );
        });

        // Recuperar las relaciones que ya tenemos
        // registradas dentro de los planes de estudio.
        $existing = DB::table('study_plan_subjects as sps')
            ->join('study_plans as sp', 'sp.id', '=', 'sps.study_plan_id')
            ->join('study_programs as pr', 'pr.id', '=', 'sp.study_program_id')
            ->join('subjects as s', 's.id', '=', 'sps.subject_id')
            ->whereColumn('pr.institution_id', 's.institution_id')
            ->select('sp.study_program_id', 'sps.subject_id')
            ->distinct()
            ->get();

        foreach ($existing as $item) {
            DB::table('study_program_subjects')->insertOrIgnore([
                'study_program_id' => $item->study_program_id,
                'subject_id' => $item->subject_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('study_program_subjects');
    }
};
