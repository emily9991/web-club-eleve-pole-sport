<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            $table->decimal('puntaje', 6, 2)->nullable()->change();
            $table->text('cita')->nullable()->after('logro');
            $table->string('medalla', 40)->nullable()->after('cita');
        });
    }

    public function down(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            $table->dropColumn(['cita', 'medalla']);
            $table->unsignedInteger('puntaje')->nullable()->change();
        });
    }
};
