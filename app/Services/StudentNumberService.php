<?php

namespace App\Services;

use App\Models\Institution;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class StudentNumberService
{
    public function generate(
        int $institutionId,
        string $firstName,
        string $paternalSurname,
        ?string $maternalSurname = null
    ): string {
        if (DB::transactionLevel() === 0) {
            throw new RuntimeException(
                'La matrícula debe generarse dentro de una transacción.'
            );
        }

        $institution = Institution::query()
            ->whereKey($institutionId)
            ->lockForUpdate()
            ->firstOrFail();

        // Usar los primeros tres caracteres del CCT.
        $cct = preg_replace(
            '/[^A-Z0-9]/',
            '',
            Str::upper(Str::ascii($institution->cct ?? ''))
        );

        if (strlen($cct) < 3) {
            throw new RuntimeException(
                'La institución necesita un CCT válido.'
            );
        }

        $prefix = substr($cct, 0, 3);

        // Iniciales de los nombres y apellidos.
        $initials = $this->initials(
            $firstName,
            $paternalSurname,
            $maternalSurname
        );

        // La institución bloqueada serializa registros concurrentes.
        $sequence = DB::table('student_number_sequences')
            ->where('institution_id', $institutionId)
            ->lockForUpdate()
            ->first();

        if (!$sequence) {
            DB::table('student_number_sequences')->insert([
                'institution_id' => $institutionId,
                'next_number' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $number = 1;
        } else {
            $number = (int) $sequence->next_number;
        }

        do {
            $studentNumber = sprintf(
                '%s-%s-%06d',
                $prefix,
                $initials,
                $number
            );

            $exists = DB::table('students')
                ->where('institution_id', $institutionId)
                ->where('student_number', $studentNumber)
                ->exists();

            $number++;
        } while ($exists);

        DB::table('student_number_sequences')
            ->where('institution_id', $institutionId)
            ->update([
                'next_number' => $number,
                'updated_at' => now(),
            ]);

        return $studentNumber;
    }

    private function initials(
        string $firstName,
        string $paternalSurname,
        ?string $maternalSurname
    ): string {
        $parts = [];

        // Hasta dos iniciales de los nombres.
        $names = preg_split(
            '/\s+/',
            trim(Str::upper(Str::ascii($firstName)))
        );

        foreach (array_slice($names, 0, 2) as $name) {
            $parts[] = substr($name, 0, 1);
        }

        // Primera inicial del apellido paterno.
        $parts[] = substr(
            Str::upper(Str::ascii(trim($paternalSurname))),
            0,
            1
        );

        // Primera inicial del apellido materno, si existe.
        if (filled($maternalSurname)) {
            $parts[] = substr(
                Str::upper(Str::ascii(trim($maternalSurname))),
                0,
                1
            );
        }

        $initials = preg_replace(
            '/[^A-Z]/',
            '',
            implode('', $parts)
        );

        return $initials !== '' ? $initials : 'ALU';
    }
}
