<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'niveau')) {
                $table->string('niveau')->nullable()->after('role')->comment('Niveau scolaire (6e, 5e, 4e, etc.)');
            }
            if (!Schema::hasColumn('users', 'classe')) {
                $table->string('classe')->nullable()->after('niveau')->comment('Classe (A, B, C, etc.)');
            }
            if (!Schema::hasColumn('users', 'password_changed')) {
                $table->boolean('password_changed')->default(false)->after('password')->comment('Indique si l\'utilisateur a changé son mot de passe par défaut');
            }
            if (!Schema::hasColumn('users', 'default_password')) {
                $table->string('default_password')->nullable()->after('password_changed')->comment('Mot de passe par défaut généré');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['niveau', 'classe', 'password_changed', 'default_password']);
        });
    }
};
