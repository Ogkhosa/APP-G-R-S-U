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
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            
            // Clé étrangère vers la table matieres
            $table->foreignId('matiere_id')
                  ->constrained('matieres')
                  ->onDelete('cascade');

            $table->string('nom_cours');      // Nom du cours
            $table->text('description')->nullable(); // Description du cours (optionnelle)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};
