<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();          // id auto-incrémenté
            $table->string('title');   // titre du livre
            $table->string('author');  // auteur du livre
            $table->integer('year');   // année de publication
            $table->timestamps();      // created_at et updated_at
            $table->string('genre')->nullable();
            $table->string('borrower')->nullable();
            $table->boolean('is_borrowed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
