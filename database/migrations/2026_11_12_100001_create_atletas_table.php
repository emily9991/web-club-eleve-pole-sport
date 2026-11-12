<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atletas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('slug', 120)->unique();
            $table->string('categoria', 50)->index();   // elite, juvenil, instructores
            $table->string('estado', 30)->default('Activo');
            $table->string('descripcion', 150);          // frase corta de la tarjeta
            $table->string('logro', 150)->nullable();
            $table->text('biografia')->nullable();
            $table->string('foto_portada')->nullable();  // ruta del archivo WebP
            $table->boolean('destacado')->default(false)->index();
            $table->json('competencias')->nullable();    // datos variables (decisión 4.2)
            $table->json('videos')->nullable();
            $table->json('redes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atletas');
    }
};
