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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->enum('type_inscription', ['cours_appui', 'formation']);
            $table->foreignId('cours_appui_id')->nullable()->constrained('cours_appuis')->onDelete('cascade');
            $table->foreignId('formation_id')->nullable()->constrained('formations')->onDelete('cascade');
            $table->foreignId('apprenant_id')->constrained('apprenants')->onDelete('cascade');
            $table->foreignId('formateur_id')->nullable()->constrained('formateurs')->onDelete('cascade');
            $table->foreignId('structure_id')->nullable()->constrained('structures')->onDelete('cascade');
            $table->dateTime('date_inscription');
            $table->text('message_apprenant')->nullable();
            $table->enum('status', ['en_attente', 'acceptee', 'refusee', 'terminee', 'annulee'])->default('en_attente');
            $table->text('reponse_formateur')->nullable();
            $table->text('motif_refus')->nullable();
            $table->dateTime('date_reponse')->nullable();
            $table->dateTime('date_terminee')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
