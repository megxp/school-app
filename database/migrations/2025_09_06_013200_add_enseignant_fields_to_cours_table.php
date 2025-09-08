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
        Schema::table('cours', function (Blueprint $table) {
            // Ajouter les colonnes manquantes pour la gestion des cours par enseignant
            $table->foreignId('enseignant_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('niveau')->nullable();
            $table->string('classe')->nullable();
            $table->string('fichier_nom')->nullable();
            $table->string('fichier_type')->nullable();
            $table->integer('fichier_taille')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('nb_telechargements')->default(0);
            $table->timestamp('date_publication')->nullable();
            
            // Modifier la colonne fichier pour être nullable
            $table->string('fichier')->nullable()->change();
            
            // Rendre matiere_id et classe_id nullable pour compatibilité
            $table->foreignId('matiere_id')->nullable()->change();
            $table->foreignId('classe_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cours', function (Blueprint $table) {
            $table->dropForeign(['enseignant_id']);
            $table->dropColumn([
                'enseignant_id',
                'niveau',
                'classe',
                'fichier_nom',
                'fichier_type',
                'fichier_taille',
                'is_active',
                'nb_telechargements',
                'date_publication'
            ]);
        });
    }
};
