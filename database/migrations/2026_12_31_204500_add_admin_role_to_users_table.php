<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'admin_role')) {
                $table->string('admin_role', 24)->nullable()->index()->after('email');
            }
            if (!Schema::hasColumn('users', 'invited_by_user_id')) {
                $table->foreignId('invited_by_user_id')
                    ->nullable()
                    ->after('admin_role')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'invited_by_user_id')) {
                $table->dropConstrainedForeignId('invited_by_user_id');
            }
            if (Schema::hasColumn('users', 'admin_role')) {
                $table->dropColumn('admin_role');
            }
        });
    }
};
