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
        Schema::create('reacciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->foreignId('elemento_1_id')->constrained('elementos')->onDelete('cascade');
            $table->foreignId('elemento_2_id')->constrained('elementos')->onDelete('cascade');
            $table->timestamps();
            
            // Índice único para evitar duplicados de combinaciones
            $table->unique(['elemento_1_id', 'elemento_2_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reacciones');
    }
};
