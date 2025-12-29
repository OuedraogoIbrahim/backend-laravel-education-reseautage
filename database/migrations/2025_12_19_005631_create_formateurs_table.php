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
        Schema::create('formateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->json('specialites');
            $table->integer('experience_years');
            $table->json('diplomes')->nullable();
            $table->text('disponibilites')->nullable();
            $table->json('type_cours');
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
        Schema::dropIfExists('formateurs');
    }
};
