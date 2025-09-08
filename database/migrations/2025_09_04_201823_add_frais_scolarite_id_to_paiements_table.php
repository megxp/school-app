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
        Schema::table('paiements', function (Blueprint $table) {
            // Ajouter la colonne frais_scolarite_id si elle n'existe pas
            if (!Schema::hasColumn('paiements', 'frais_scolarite_id')) {
                $table->unsignedBigInteger('frais_scolarite_id')->nullable()->after('user_id');
                $table->foreign('frais_scolarite_id')->references('id')->on('frais_scolarites')->onDelete('set null');
            }
            
            // Renommer paid_at en date si nécessaire
            if (Schema::hasColumn('paiements', 'paid_at') && !Schema::hasColumn('paiements', 'date')) {
                $table->renameColumn('paid_at', 'date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            // Supprimer la clé étrangère et la colonne
            if (Schema::hasColumn('paiements', 'frais_scolarite_id')) {
                $table->dropForeign(['frais_scolarite_id']);
                $table->dropColumn('frais_scolarite_id');
            }
            
            // Renommer date en paid_at si nécessaire
            if (Schema::hasColumn('paiements', 'date') && !Schema::hasColumn('paiements', 'paid_at')) {
                $table->renameColumn('date', 'paid_at');
            }
        });
    }
};