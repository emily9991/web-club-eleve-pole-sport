<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('es_afiliado')->default(false)->after('password');
            $table->string('codigo_afiliacion', 80)->nullable()->after('es_afiliado');
            $table->timestamp('privacidad_aceptada_en')->nullable()->after('codigo_afiliacion');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['es_afiliado', 'codigo_afiliacion', 'privacidad_aceptada_en']);
        });
    }
};
