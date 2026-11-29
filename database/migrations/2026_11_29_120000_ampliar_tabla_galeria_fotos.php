<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('galeria_fotos', function (Blueprint $table) {
            $table->string('categoria', 30)->default('competencias')->index();
            $table->boolean('destacada')->default(false);
            $table->foreignId('evento_id')->nullable()->constrained('eventos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('galeria_fotos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('evento_id');
            $table->dropColumn(['categoria', 'destacada']);
        });
    }
};
