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
        // Enhance matieres table
        Schema::table('matieres', function (Blueprint $table) {
            if (!Schema::hasColumn('matieres', 'niveau')) {
                $table->string('niveau')->after('nom')->comment('Niveau scolaire (6e, 5e, 4e, etc.)');
            }
            if (!Schema::hasColumn('matieres', 'enseignant_id')) {
                $table->unsignedBigInteger('enseignant_id')->nullable()->after('niveau');
                $table->foreign('enseignant_id')->references('id')->on('users');
            }
            if (!Schema::hasColumn('matieres', 'coefficient_matiere')) {
                $table->decimal('coefficient_matiere', 3, 1)->default(1.0)->after('enseignant_id')->comment('Coefficient de la matière');
            }
            if (!Schema::hasColumn('matieres', 'description')) {
                $table->text('description')->nullable()->after('coefficient_matiere');
            }
        });

        // Enhance notes table
        Schema::table('notes', function (Blueprint $table) {
            if (!Schema::hasColumn('notes', 'type_evaluation')) {
                $table->string('type_evaluation')->default('devoir')->after('coefficient')->comment('Type: devoir, controle, examen');
            }
            if (!Schema::hasColumn('notes', 'date_evaluation')) {
                $table->date('date_evaluation')->nullable()->after('type_evaluation');
            }
            if (!Schema::hasColumn('notes', 'note_sur')) {
                $table->decimal('note_sur', 4, 2)->default(20.00)->after('date_evaluation')->comment('Note sur combien (ex: 20)');
            }
            if (!Schema::hasColumn('notes', 'observation')) {
                $table->text('observation')->nullable()->after('note_sur');
            }
        });

        // Create bulletins table for report cards
        if (!Schema::hasTable('bulletins')) {
            Schema::create('bulletins', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('trimestre'); // 1er, 2e, 3e trimestre
                $table->string('annee_scolaire'); // 2024-2025
                $table->decimal('moyenne_generale', 4, 2)->nullable();
                $table->text('appreciation_generale')->nullable();
                $table->boolean('is_published')->default(false);
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users');
                $table->unique(['user_id', 'trimestre', 'annee_scolaire']);
            });
        }

        // Create bulletin_matieres table for subject averages in bulletins
        if (!Schema::hasTable('bulletin_matieres')) {
            Schema::create('bulletin_matieres', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('bulletin_id');
                $table->unsignedBigInteger('matiere_id');
                $table->decimal('moyenne_matiere', 4, 2)->nullable();
                $table->text('appreciation')->nullable();
                $table->timestamps();

                $table->foreign('bulletin_id')->references('id')->on('bulletins')->onDelete('cascade');
                $table->foreign('matiere_id')->references('id')->on('matieres');
                $table->unique(['bulletin_id', 'matiere_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletin_matieres');
        Schema::dropIfExists('bulletins');
        
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['type_evaluation', 'date_evaluation', 'note_sur', 'observation']);
        });

        Schema::table('matieres', function (Blueprint $table) {
            $table->dropForeign(['enseignant_id']);
            $table->dropColumn(['niveau', 'enseignant_id', 'coefficient_matiere', 'description']);
        });
    }
};
