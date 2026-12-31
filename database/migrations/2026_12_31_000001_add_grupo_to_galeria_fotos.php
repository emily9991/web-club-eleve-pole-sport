<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeria_fotos', function (Blueprint $t) {
            $t->string('grupo', 150)->nullable()->index();
            $t->unsignedSmallInteger('grupo_orden')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('galeria_fotos', fn (Blueprint $t) => $t->dropColumn(['grupo', 'grupo_orden']));
    }
};
