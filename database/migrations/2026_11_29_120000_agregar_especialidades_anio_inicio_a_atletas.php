<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            $table->json('especialidades')->nullable()->after('medalla');
            $table->unsignedSmallInteger('anio_inicio')->nullable()->after('especialidades');
        });
    }

    public function down(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            $table->dropColumn(['especialidades', 'anio_inicio']);
        });
    }
};
