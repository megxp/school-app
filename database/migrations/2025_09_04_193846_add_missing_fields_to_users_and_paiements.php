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
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('eleve')->after('email');
            }
            if (!Schema::hasColumn('users', 'telephone')) {
                $table->string('telephone')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'adresse')) {
                $table->text('adresse')->nullable()->after('telephone');
            }
            if (!Schema::hasColumn('users', 'classe_id')) {
                $table->unsignedBigInteger('classe_id')->nullable()->after('adresse');
            }
        });
        
        Schema::table('paiements', function (Blueprint $table) {
            if (!Schema::hasColumn('paiements', 'reference')) {
                $table->string('reference')->nullable()->after('date');
            }
            if (!Schema::hasColumn('paiements', 'moyen_paiement')) {
                $table->string('moyen_paiement')->nullable()->after('reference');
            }
            if (!Schema::hasColumn('paiements', 'statut')) {
                $table->string('statut')->default('payé')->after('moyen_paiement');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'telephone', 'adresse', 'classe_id']);
        });
        
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropColumn(['reference', 'moyen_paiement', 'statut']);
        });
    }
};