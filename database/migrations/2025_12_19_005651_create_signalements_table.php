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
        Schema::create('signalements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('signaleur_id')->constrained('users')->onDelete('cascade');
            $table->enum('signale_type', ['user', 'cours_appui', 'formation', 'avis']);
            $table->unsignedBigInteger('signale_id');
            $table->enum('motif', ['contenu_inapproprie', 'arnaque', 'fausses_infos', 'autre']);
            $table->text('description');
            $table->enum('status', ['en_attente', 'traite', 'rejete'])->default('en_attente');
            $table->foreignId('traite_par')->nullable()->constrained('users')->onDelete('set null');
            $table->text('action_prise')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signalements');
    }
};
