<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeria_fotos', fn (Blueprint $t) => $t->string('album', 60)->nullable()->index());
    }

    public function down(): void
    {
        Schema::table('galeria_fotos', fn (Blueprint $t) => $t->dropColumn('album'));
    }
};
