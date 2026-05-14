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
        Schema::create('pfp_rubros', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | PRIMARY KEY
            |--------------------------------------------------------------------------
            */

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | INFORMACIÓN DEL RUBRO
            |--------------------------------------------------------------------------
            */

            // Ejemplo: 2111
            $table->string('rubro', 50)
                  ->unique();

            // Ejemplo:
            // Materiales, útiles y equipos menores de oficina
            $table->string('concepto');

            /*
            |--------------------------------------------------------------------------
            | RELACIÓN CON CATEGORÍAS DE RUBROS
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('categoria_id')
                  ->nullable();

            /*
            |--------------------------------------------------------------------------
            | ESTATUS
            |--------------------------------------------------------------------------
            */

            $table->boolean('id_status')
                  ->default(1);

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMPS
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | ÍNDICES
            |--------------------------------------------------------------------------
            */

            $table->index('categoria_id');

            $table->index('concepto');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY
            |--------------------------------------------------------------------------
            */

            $table->foreign('categoria_id')
                  ->references('id')
                  ->on('pfp_categorias_rubros')
                  ->nullOnDelete()
                  ->cascadeOnUpdate();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pfp_rubros');
    }
};