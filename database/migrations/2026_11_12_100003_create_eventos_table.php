<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('descripcion', 255);
            $table->string('tipo', 50);                  // Nacional, Masterclass, Torneo Abierto
            $table->date('fecha_inicio')->index();
            $table->date('fecha_fin')->nullable();       // null si es un solo día
            $table->string('lugar', 100);
            $table->boolean('inscripciones_abiertas')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
