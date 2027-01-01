<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('eventos', function (Blueprint $t) {
            $t->string('afiche')->nullable();
            $t->boolean('publicado')->default(true);
            $t->boolean('creado_panel')->default(false);
        });
    }
    public function down(): void
    {
        Schema::table('eventos', fn (Blueprint $t) => $t->dropColumn(['afiche', 'publicado', 'creado_panel']));
    }
};
