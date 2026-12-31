<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('panel_usuario_modulos')) {
            return;
        }
        Schema::create('panel_usuario_modulos', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 40)->unique(); // camino, instructor, vault, agenda, configuracion
            $table->string('etiqueta', 80);
            $table->unsignedInteger('orden')->default(0);
            $table->boolean('habilitado')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panel_usuario_modulos');
    }
};
