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
        Schema::create('demandes_mise_en_avant', function (Blueprint $table) {
            $table->id();
            $table->enum('demandeur_type', ['formateur', 'structure']);
            $table->unsignedBigInteger('demandeur_id');
            $table->enum('type_mise_en_avant', ['profil', 'cours_appui', 'formation']);
            $table->foreignId('cours_appui_id')->nullable()->constrained('cours_appuis')->onDelete('cascade');
            $table->foreignId('formation_id')->nullable()->constrained('formations')->onDelete('cascade');
            $table->integer('duree_jours');
            $table->text('justification');
            $table->enum('status', ['en_attente', 'approuvee', 'rejetee'])->default('en_attente');
            $table->foreignId('traite_par')->nullable()->constrained('users')->onDelete('set null');
            $table->text('motif_rejet')->nullable();
            $table->dateTime('date_debut')->nullable();
            $table->dateTime('date_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes_mise_en_avant');
    }
};
