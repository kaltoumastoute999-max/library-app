<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('books', function (Blueprint $table) {
        $table->decimal('price', 8, 2)->nullable();
        $table->text('summary')->nullable();
        $table->string('image')->nullable();
        // ajoute aussi genre si tu veux
        $table->string('genre')->nullable();
    });
}

public function down()
{
    Schema::table('books', function (Blueprint $table) {
        $table->dropColumn(['price', 'summary', 'image', 'genre']);
    });
}


};
