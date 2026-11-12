<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atleta_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('atleta_id')->constrained('atletas')->cascadeOnDelete();
            $table->string('archivo');                   // ruta del archivo WebP
            $table->string('descripcion', 150);          // texto alternativo (alt)
            $table->unsignedTinyInteger('orden')->default(0);
            $table->timestamps();
            $table->index(['atleta_id', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atleta_fotos');
    }
};
