<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Identidad del estudiante
            $table->string('first_name', 100)->nullable();
            $table->string('paternal_surname', 100)->nullable();
            $table->string('maternal_surname', 100)->nullable();
            $table->string('curp', 18)->nullable();

            // Domicilio
            $table->string('street', 150)->nullable();
            $table->string('exterior_number', 20)->nullable();
            $table->string('interior_number', 20)->nullable();
            $table->string('neighborhood', 120)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('municipality', 120)->nullable();
            $table->string('state', 120)->nullable();
            $table->string('country', 100)->nullable();

            // Contacto de emergencia
            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_phone', 25)->nullable();
            $table->string('emergency_contact_relationship', 60)->nullable();

            // Información administrativa
            $table->date('admission_date')->nullable();
            $table->date('withdrawal_date')->nullable();
            $table->text('administrative_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'paternal_surname',
                'maternal_surname',
                'curp',
                'street',
                'exterior_number',
                'interior_number',
                'neighborhood',
                'postal_code',
                'city',
                'municipality',
                'state',
                'country',
                'emergency_contact_name',
                'emergency_contact_phone',
                'emergency_contact_relationship',
                'admission_date',
                'withdrawal_date',
                'administrative_notes',
            ]);
        });
    }
};
