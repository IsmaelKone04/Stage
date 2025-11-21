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
        Schema::table('forages', function (Blueprint $table) {
            // Ajouter la colonne rig_id
            $table->foreignId('rig_id')
                  ->nullable()
                  ->constrained('rigs')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forages', function (Blueprint $table) {
            $table->dropForeign(['rig_id']);
            $table->dropColumn('rig_id');
        });
    }
};