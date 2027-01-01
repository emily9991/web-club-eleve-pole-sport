<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $t) {
            $t->unsignedBigInteger('creado_por')->nullable();
            $t->string('enlace_externo')->nullable();
            $t->string('enlace_texto', 60)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('eventos', fn (Blueprint $t) => $t->dropColumn(['creado_por', 'enlace_externo', 'enlace_texto']));
    }
};
