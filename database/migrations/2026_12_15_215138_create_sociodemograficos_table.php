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
        Schema::create('sociodemograficos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trabajador_id')->constrained('trabajadores')->onDelete('cascade')->unique();
            $table->string('afinidadPersonaContacto')->nullable();
            $table->string('estadoCivil')->nullable();
            $table->string('nivelEducativo')->nullable();
            $table->string('sexo',9)->default('masculino')->nullable();
            $table->string('eps')->nullable();
            $table->string('personasACargo')->nullable();
            $table->string('estrato')->nullable();
            $table->string('tipoVivienda')->nullable();
            $table->string('tiempoDesplazamiento')->nullable();
            $table->string('medioTransporte')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sociodemograficos');
    }
};
