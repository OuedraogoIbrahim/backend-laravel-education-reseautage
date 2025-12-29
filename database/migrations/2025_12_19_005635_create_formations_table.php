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
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formateur_id')->nullable()->constrained('formateurs')->onDelete('cascade');
            $table->foreignId('structure_id')->nullable()->constrained('structures')->onDelete('cascade');
            $table->string('titre');
            $table->string('domaine');
            $table->text('description');
            $table->text('objectifs')->nullable();
            $table->text('prerequis')->nullable();
            $table->text('programme')->nullable();
            $table->enum('niveau', ['debutant', 'intermediaire', 'avance', 'tous']);
            $table->enum('type_formation', ['presentiel', 'en_ligne', 'hybride']);
            $table->string('duree');
            $table->string('periode')->nullable();
            $table->string('lieu')->nullable();
            $table->string('tarif_indicatif');
            $table->boolean('certificat_delivre')->default(false);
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
        Schema::dropIfExists('formations');
    }
};
