<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->string('slug', 120)->nullable()->unique()->after('nombre');
            $table->text('convocatoria')->nullable()->after('descripcion');
            $table->json('categorias')->nullable()->after('convocatoria');
            $table->text('requisitos')->nullable()->after('categorias');
            $table->text('reglamento')->nullable()->after('requisitos');
            $table->string('enlace_inscripcion', 255)->nullable()->after('inscripciones_abiertas');
        });

        Schema::create('evento_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->string('archivo');
            $table->string('descripcion', 200);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evento_fotos');

        Schema::table('eventos', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'convocatoria', 'categorias', 'requisitos', 'reglamento', 'enlace_inscripcion']);
        });
    }
};
