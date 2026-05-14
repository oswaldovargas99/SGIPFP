<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pfp_convocatorias', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | AUDITORÍA
            |--------------------------------------------------------------------------
            | Usuario administrador que creó la convocatoria
            */

            $table->foreignId('creado_por')
                  ->nullable()
                  ->constrained('pfp_usuarios')
                  ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | INFORMACIÓN PRINCIPAL DE LA CONVOCATORIA
            |--------------------------------------------------------------------------
            */

            $table->string('nombre_convocatoria', 255);

            $table->string('lema', 255)
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | DATOS INSTITUCIONALES
            |--------------------------------------------------------------------------
            */

            $table->string('responsable', 255)
                  ->nullable();

            $table->string('cargo', 255)
                  ->nullable();

            $table->string('coordinador_posgrado', 255)
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | FECHAS DE VIGENCIA
            |--------------------------------------------------------------------------
            */

            $table->date('fecha_inicio')
                  ->nullable();

            $table->date('fecha_fin')
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | EJERCICIO / AÑO
            |--------------------------------------------------------------------------
            */

            $table->string('anio', 4)->unique();

            /*
            |--------------------------------------------------------------------------
            | MONTO GENERAL ASIGNADO
            |--------------------------------------------------------------------------
            */

            $table->decimal('monto_asignado', 12, 2)
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ESTATUS
            |--------------------------------------------------------------------------
            | 1 = Activa
            | 0 = Inactiva
            */

            $table->boolean('id_status')
                  ->default(1);

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pfp_convocatorias');
    }
};