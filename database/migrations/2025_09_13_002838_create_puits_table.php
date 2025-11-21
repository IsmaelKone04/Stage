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
        Schema::create('puits', function (Blueprint $table) {
            $table->id();
            $table->string('nom_puits')->unique();
            $table->foreignId('bloc_id')->constrained('blocs')->cascadeOnDelete();
            $table->enum('localisation', ['Onshore','Offshore'])->nullable();
            $table->decimal('latitude_tete',10,7)->nullable();
            $table->decimal('longitude_tete',10,7)->nullable();
            $table->decimal('coord_x_tete',12,4)->nullable();
            $table->decimal('coord_y_tete',12,4)->nullable();
            $table->decimal('latitude_fond',10,7)->nullable();
            $table->decimal('longitude_fond',10,7)->nullable();
            $table->decimal('coord_x_fond',12,4)->nullable();
            $table->decimal('coord_y_fond',12,4)->nullable();
            $table->string('Status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('puits');
    }
};
