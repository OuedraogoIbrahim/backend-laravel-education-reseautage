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
        Schema::create('structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->string('nom_structure');
            $table->enum('type_structure', ['centre_formation', 'ecole_privee', 'autre']);
            $table->string('numero_agrement')->nullable();
            $table->year('annee_creation')->nullable();
            $table->json('domaines');
            $table->integer('nombre_formateurs')->nullable();
            $table->json('equipements')->nullable();
            $table->decimal('note_moyenne', 3, 2)->default(0);
            $table->integer('nombre_avis')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->dateTime('featured_until')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('structures');
    }
};
