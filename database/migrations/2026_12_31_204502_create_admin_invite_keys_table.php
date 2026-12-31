<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('admin_invite_keys')) {
            return;
        }
        Schema::create('admin_invite_keys', function (Blueprint $table) {
            $table->id();
            $table->string('token_hash', 64)->unique();
            $table->string('prefijo_visible', 16);
            $table->string('rol_asignado', 24); // co_admin, operador
            $table->string('email_restringido', 150)->nullable();
            $table->foreignId('creado_por')->constrained('users')->cascadeOnDelete();
            $table->foreignId('usado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('expira_en')->nullable();
            $table->timestamp('usado_en')->nullable();
            $table->timestamp('revocada_en')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_invite_keys');
    }
};
