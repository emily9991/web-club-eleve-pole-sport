<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('panel_usuario_modulos', function (Blueprint $t) {
            $t->text('texto')->nullable();
            $t->string('media_url')->nullable();
            $t->string('media_tipo', 10)->nullable();
            $t->string('enlace')->nullable();
            $t->string('enlace_texto', 60)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('panel_usuario_modulos', fn (Blueprint $t) => $t->dropColumn(['texto', 'media_url', 'media_tipo', 'enlace', 'enlace_texto']));
    }
};
