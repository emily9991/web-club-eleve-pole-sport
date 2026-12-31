<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('secciones_tarjetas')) {
            return;
        }
        Schema::create('secciones_tarjetas', function (Blueprint $table) {
            $table->id();
            $table->string('seccion', 32)->index(); // inicio, atletas, eventos, galeria
            $table->string('titulo', 140);
            $table->string('subtitulo', 255)->nullable();
            $table->string('imagen_url', 255)->nullable();
            $table->string('cta_texto', 60)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->unsignedInteger('orden')->default(0);
            $table->boolean('activa')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('secciones_tarjetas');
    }
};
