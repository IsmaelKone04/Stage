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
        Schema::create('forages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('puits_id')->constrained('puits')->onDelete('cascade');
            $table->enum('Type', ['Exploration','evaluation','Production'])->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->decimal('profondeur_eau',12,2)->nullable();
            $table->decimal('kb',12,2)->nullable();
            $table->decimal('td_ft',12,2)->nullable();
            $table->decimal('td_m',12,2)->nullable();
            $table->string('statuts')->nullable(); //sec, gaz, huile, etc.
            $table->string('formation')->nullable();
            $table->string('horizons_fores')->nullable();
            $table->foreignId('bloc_id')->constrained('blocs')->onDelete('cascade');
            $table->foreignId('operateur_id')->constrained('operateurs')->onDelete('cascade');
            $table->decimal('cout_usd',15,2)->nullable();
            $table->decimal('budget_afe',15,2)->nullable();
            $table->decimal('variations',15,2)->nullable();
            $table->integer('duree')->nullable();
            $table->string('objectifs')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forages');
    }
};
