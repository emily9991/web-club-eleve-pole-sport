<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contactos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('email', 150);
            $table->string('telefono', 20)->nullable();
            $table->text('mensaje');
            $table->boolean('enviado_correo')->default(false);
            $table->timestamps();                        // created_at reemplaza fecha_envio
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
