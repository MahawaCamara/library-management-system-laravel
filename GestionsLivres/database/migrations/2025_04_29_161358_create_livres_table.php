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
        Schema::create('livres', function (Blueprint $table) {
            $table->id();

            // Infos auteur
            $table->string('author_first_name');
            $table->string('author_last_name');
            $table->string('author_email')->unique();
            $table->string('author_phone');

            // Infos livre
            $table->string('title');
            $table->string('category'); // menu déroulant côté formulaire
            $table->text('description')->nullable();
            $table->date('publication_date');
            $table->string('cover_image')->nullable(); // chemin de l'image uploadée

            $table->timestamps(); // created_at et updated_at
        });
     }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
