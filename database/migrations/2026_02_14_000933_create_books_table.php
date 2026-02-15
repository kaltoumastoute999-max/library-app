<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // clé primaire auto-incrémentée
            $table->string('title'); // titre du livre
            $table->string('author'); // auteur
            $table->string('category')->nullable(); // catégorie (Fiction, Non-Fiction...)
            $table->string('genre')->nullable(); // genre (optionnel)
            $table->decimal('price', 8, 2)->nullable(); // prix
            $table->string('image')->nullable(); // chemin ou URL de l'image
            $table->string('borrower')->nullable(); // emprunteur (optionnel)
            $table->boolean('is_borrowed')->default(false); // statut : emprunté ou dispo
            $table->timestamps(); // created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
