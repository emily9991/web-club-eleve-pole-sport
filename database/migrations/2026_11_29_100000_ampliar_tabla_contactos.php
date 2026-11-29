<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contactos', function (Blueprint $table) {
            $table->string('tipo_consulta', 30)->default('general')->after('telefono');
            $table->string('sede', 60)->nullable()->after('tipo_consulta');
            $table->string('asunto', 150)->nullable()->after('sede');
            $table->boolean('consentimiento')->default(false)->after('mensaje');
        });
    }

    public function down(): void
    {
        Schema::table('contactos', function (Blueprint $table) {
            $table->dropColumn(['tipo_consulta', 'sede', 'asunto', 'consentimiento']);
        });
    }
};
