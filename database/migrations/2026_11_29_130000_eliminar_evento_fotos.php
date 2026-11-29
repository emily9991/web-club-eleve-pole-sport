<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('evento_fotos');
    }

    public function down(): void
    {
        Schema::create('evento_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->string('archivo');
            $table->string('descripcion', 200);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();
        });
    }
};
