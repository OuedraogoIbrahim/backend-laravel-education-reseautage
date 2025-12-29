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
        Schema::create('cours_appuis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formateur_id')->constrained('formateurs')->onDelete('cascade');
            $table->string('titre');
            $table->string('matiere');
            $table->enum('niveau', ['primaire', 'college', 'lycee', 'superieur']);
            $table->string('classe_cible')->nullable();
            $table->text('description');
            $table->json('type_cours');
            $table->string('tarif_indicatif');
            $table->string('zone_intervention')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', ['en_attente', 'valide', 'rejete', 'archive'])->default('en_attente');
            $table->text('motif_rejet')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('validated_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->dateTime('featured_until')->nullable();
            $table->integer('vues')->default(0);
            $table->integer('nombre_inscriptions')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cours_appuis');
    }
};
