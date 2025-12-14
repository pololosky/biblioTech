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
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            // Clé étrangère vers la table users
            $table->foreignId('user_id')
                  ->constrained('users') // Assure que la colonne user_id est une clé étrangère valide
                  ->onDelete('cascade'); // Si l'utilisateur est supprimé, ses favoris le sont aussi
                
            // Clé étrangère vers la table livres
            $table->foreignId('livre_id')
                  ->constrained('livres') // Assure que la colonne livre_id est une clé étrangère valide
                  ->onDelete('cascade'); // Si le livre est supprimé, il disparaît des favoris
                
            // Définir que la combinaison user_id + livre_id est unique (un seul favori par livre et par utilisateur)
            $table->unique(['user_id', 'livre_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};