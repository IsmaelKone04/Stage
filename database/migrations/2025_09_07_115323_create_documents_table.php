<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('reference')->unique();
            $table->text('description')->nullable();
            $table->string('fichier');
            $table->string('extension');
            $table->decimal('taille', 10, 2);
            $table->string('categorie');
            $table->year('annee')->nullable();
            $table->string('auteur')->nullable();
            $table->text('mots_cles')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('documents');
    }
};